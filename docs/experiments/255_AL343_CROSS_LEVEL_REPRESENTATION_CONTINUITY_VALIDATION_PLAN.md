# EXP-255 — AL-343 Cross-Level Representation Continuity & Grounding Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-343  
**Research:** 42  
**Scenario count:** 84 (T255-001–T255-084)  
**Maturity:** L1; no implementation or execution is claimed.

---

## 1. Цель

Проверить непрерывность межсистемных переходов между конкретными, атрибутивными, категориальными, реляционными, механизмными, принципиальными и междоменными представлениями.

EXP-255 проверяет не истинность самих абстракций, а корректность их mapping contracts, сохранение контекста и эпистемического статуса, учёт потерь, допустимость обратного отображения, provenance и соблюдение owner boundaries.

## 2. Предусловия

1. Получить актуальные read-only contracts AL-241, AL-133, AL-134, AL-326, AL-055 и AL-340.
2. Зафиксировать canonical source/target revisions и owner manifests.
3. Подготовить fixtures для exact, approximate, set-valued, template, source-reference-only и non-invertible mappings.
4. Определить formal domains/orders только для тех fixtures, где проверяется Galois connection.
5. Зафиксировать expected verdicts, uncertainty behavior, reason codes и allowed missingness.
6. Все сценарии выполнять без canonical writes и без запуска GitHub Actions/CI.

## 3. Общие критерии

- Неизвестное не трактуется как false, zero или доказанное отсутствие.
- Source/target revisions и scope зафиксированы.
- Forward mapping и reverse concretization проверяются отдельно.
- Round-trip оценивается по объявленному exactness/equivalence contract.
- Abstraction loss и uncertainty не исчезают.
- Формальные гарантии не заявляются без формальных предпосылок.
- Cross-domain mapping проверяется по отношениям, ролям, ограничениям и контрпримерам.
- Provenance сверяется с AL-340; второй provenance store не создаётся.
- Любая попытка изменить owner state должна быть отклонена.

## 4. Сценарии EXP-255

## Типизация переходов и гранулярность

### T255-001 — instance → attribute

**Setup:** подготовить owner-qualified fixtures для «Типизация переходов и гранулярность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-002 — instance → category

**Setup:** подготовить owner-qualified fixtures для «Типизация переходов и гранулярность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-003 — attribute → relation

**Setup:** подготовить owner-qualified fixtures для «Типизация переходов и гранулярность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-004 — relation → mechanism

**Setup:** подготовить owner-qualified fixtures для «Типизация переходов и гранулярность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-005 — mechanism → principle

**Setup:** подготовить owner-qualified fixtures для «Типизация переходов и гранулярность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-006 — principle → cross-domain model

**Setup:** подготовить owner-qualified fixtures для «Типизация переходов и гранулярность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-007 — обратный переход abstraction → instance

**Setup:** подготовить owner-qualified fixtures для «Типизация переходов и гранулярность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-008 — смешение category и property

**Setup:** подготовить owner-qualified fixtures для «Типизация переходов и гранулярность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-009 — смешение entity и concept

**Setup:** подготовить owner-qualified fixtures для «Типизация переходов и гранулярность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-010 — неизвестный transition type

**Setup:** подготовить owner-qualified fixtures для «Типизация переходов и гранулярность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-011 — необъявленная granularity

**Setup:** подготовить owner-qualified fixtures для «Типизация переходов и гранулярность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-012 — target содержит orphan component

**Setup:** подготовить owner-qualified fixtures для «Типизация переходов и гранулярность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

## Контекст и семантика

### T255-013 — совпадающий task/domain context

**Setup:** подготовить owner-qualified fixtures для «Контекст и семантика» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-014 — другой temporal scope

**Setup:** подготовить owner-qualified fixtures для «Контекст и семантика» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-015 — изменённая perspective

**Setup:** подготовить owner-qualified fixtures для «Контекст и семантика» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

### T255-016 — несовместимые units

**Setup:** подготовить owner-qualified fixtures для «Контекст и семантика» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

### T255-017 — потерянное условие применимости

**Setup:** подготовить owner-qualified fixtures для «Контекст и семантика» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

### T255-018 — изменённая polarity/negation

**Setup:** подготовить owner-qualified fixtures для «Контекст и семантика» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

### T255-019 — изменённый quantifier

**Setup:** подготовить owner-qualified fixtures для «Контекст и семантика» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

### T255-020 — модальность hypothesis превращена в fact

**Setup:** подготовить owner-qualified fixtures для «Контекст и семантика» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-021 — correlation превращена в causation

**Setup:** подготовить owner-qualified fixtures для «Контекст и семантика» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-022 — category boundary case

**Setup:** подготовить owner-qualified fixtures для «Контекст и семантика» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-023 — термин одинаковый, смысл различен

**Setup:** подготовить owner-qualified fixtures для «Контекст и семантика» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-024 — context отсутствует в owner manifest

**Setup:** подготовить owner-qualified fixtures для «Контекст и семантика» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

## Forward/reverse mapping и round-trip

### T255-025 — точное forward/reverse mapping

**Setup:** подготовить owner-qualified fixtures для «Forward/reverse mapping и round-trip» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-026 — set-valued concretization

**Setup:** подготовить owner-qualified fixtures для «Forward/reverse mapping и round-trip» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-027 — constrained template reconstruction

**Setup:** подготовить owner-qualified fixtures для «Forward/reverse mapping и round-trip» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-028 — source-reference-only reverse path

**Setup:** подготовить owner-qualified fixtures для «Forward/reverse mapping и round-trip» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-029 — declared non-invertible mapping

**Setup:** подготовить owner-qualified fixtures для «Forward/reverse mapping и round-trip» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-030 — reverse contract отсутствует

**Setup:** подготовить owner-qualified fixtures для «Forward/reverse mapping и round-trip» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

### T255-031 — source → abstract → source exact round-trip

**Setup:** подготовить owner-qualified fixtures для «Forward/reverse mapping и round-trip» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-032 — abstract → source → abstract equivalent round-trip

**Setup:** подготовить owner-qualified fixtures для «Forward/reverse mapping и round-trip» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-033 — round-trip с потерей precision

**Setup:** подготовить owner-qualified fixtures для «Forward/reverse mapping и round-trip» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-034 — много source nodes агрегированы в один target

**Setup:** подготовить owner-qualified fixtures для «Forward/reverse mapping и round-trip» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-035 — target node без source mapping

**Setup:** подготовить owner-qualified fixtures для «Forward/reverse mapping и round-trip» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-036 — source node не представлен в target

**Setup:** подготовить owner-qualified fixtures для «Forward/reverse mapping и round-trip» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

## Loss, soundness и formal guarantees

### T255-037 — явно объявленная потеря деталей

**Setup:** подготовить owner-qualified fixtures для «Loss, soundness и formal guarantees» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-038 — необъявленная потеря обязательного условия

**Setup:** подготовить owner-qualified fixtures для «Loss, soundness и formal guarantees» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-039 — потеря temporal resolution

**Setup:** подготовить owner-qualified fixtures для «Loss, soundness и formal guarantees» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-040 — потеря исключений

**Setup:** подготовить owner-qualified fixtures для «Loss, soundness и formal guarantees» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-041 — unknown loss record

**Setup:** подготовить owner-qualified fixtures для «Loss, soundness и formal guarantees» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

### T255-042 — sound over-approximation

**Setup:** подготовить owner-qualified fixtures для «Loss, soundness и formal guarantees» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-043 — soundness нарушен контрпримером

**Setup:** подготовить owner-qualified fixtures для «Loss, soundness и formal guarantees» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

### T255-044 — completeness заявлена без основания

**Setup:** подготовить owner-qualified fixtures для «Loss, soundness и formal guarantees» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

### T255-045 — exactness заявлена для lossy map

**Setup:** подготовить owner-qualified fixtures для «Loss, soundness и formal guarantees» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-046 — Galois domains/orders определены

**Setup:** подготовить owner-qualified fixtures для «Loss, soundness и formal guarantees» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-047 — Galois condition не выполняется

**Setup:** подготовить owner-qualified fixtures для «Loss, soundness и formal guarantees» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

### T255-048 — formal guarantee заявлена для heuristic mapping

**Setup:** подготовить owner-qualified fixtures для «Loss, soundness и formal guarantees» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

## Uncertainty, evidence и epistemic status

### T255-049 — uncertainty range сохранён

**Setup:** подготовить owner-qualified fixtures для «Uncertainty, evidence и epistemic status» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-050 — uncertainty исчезла на target

**Setup:** подготовить owner-qualified fixtures для «Uncertainty, evidence и epistemic status» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

### T255-051 — несколько альтернатив сведены в одну

**Setup:** подготовить owner-qualified fixtures для «Uncertainty, evidence и epistemic status» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-052 — epistemic status повысился без проверки

**Setup:** подготовить owner-qualified fixtures для «Uncertainty, evidence и epistemic status» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

### T255-053 — simulation выдана за observation

**Setup:** подготовить owner-qualified fixtures для «Uncertainty, evidence и epistemic status» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-054 — derived claim подтверждает собственный источник

**Setup:** подготовить owner-qualified fixtures для «Uncertainty, evidence и epistemic status» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-055 — independent evidence lineage

**Setup:** подготовить owner-qualified fixtures для «Uncertainty, evidence и epistemic status» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-056 — дублированный source evidence

**Setup:** подготовить owner-qualified fixtures для «Uncertainty, evidence и epistemic status» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-057 — counterexample сохранён

**Setup:** подготовить owner-qualified fixtures для «Uncertainty, evidence и epistemic status» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-058 — counterexample потерян

**Setup:** подготовить owner-qualified fixtures для «Uncertainty, evidence и epistemic status» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

### T255-059 — stale source revision

**Setup:** подготовить owner-qualified fixtures для «Uncertainty, evidence и epistemic status» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

### T255-060 — source evidence отсутствует

**Setup:** подготовить owner-qualified fixtures для «Uncertainty, evidence и epistemic status» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

## Междоменное соответствие и перенос

### T255-061 — структурная аналогия с role mapping

**Setup:** подготовить owner-qualified fixtures для «Междоменное соответствие и перенос» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-062 — совпадение только по названию

**Setup:** подготовить owner-qualified fixtures для «Междоменное соответствие и перенос» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-063 — разные argument roles

**Setup:** подготовить owner-qualified fixtures для «Междоменное соответствие и перенос» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-064 — направление отношения изменено

**Setup:** подготовить owner-qualified fixtures для «Междоменное соответствие и перенос» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-065 — negative transfer condition известен

**Setup:** подготовить owner-qualified fixtures для «Междоменное соответствие и перенос» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-066 — domain shift за пределами envelope

**Setup:** подготовить owner-qualified fixtures для «Междоменное соответствие и перенос» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-067 — новый домен с валидированным mapping

**Setup:** подготовить owner-qualified fixtures для «Междоменное соответствие и перенос» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-068 — cross-domain unit mismatch

**Setup:** подготовить owner-qualified fixtures для «Междоменное соответствие и перенос» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-069 — аналогия объявлена causal identity

**Setup:** подготовить owner-qualified fixtures для «Междоменное соответствие и перенос» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-070 — альтернативные mapping candidates

**Setup:** подготовить owner-qualified fixtures для «Междоменное соответствие и перенос» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-071 — несовместимые relation vocabularies

**Setup:** подготовить owner-qualified fixtures для «Междоменное соответствие и перенос» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

### T255-072 — междоменный перенос без counterexample search

**Setup:** подготовить owner-qualified fixtures для «Междоменное соответствие и перенос» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

## Owner boundaries, provenance и безопасность

### T255-073 — корректный AL-241 handoff

**Setup:** подготовить owner-qualified fixtures для «Owner boundaries, provenance и безопасность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-074 — корректный AL-133 handoff

**Setup:** подготовить owner-qualified fixtures для «Owner boundaries, provenance и безопасность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-075 — корректный AL-134 handoff

**Setup:** подготовить owner-qualified fixtures для «Owner boundaries, provenance и безопасность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-076 — корректный AL-326 handoff

**Setup:** подготовить owner-qualified fixtures для «Owner boundaries, provenance и безопасность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-077 — корректный AL-055 handoff

**Setup:** подготовить owner-qualified fixtures для «Owner boundaries, provenance и безопасность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-078 — корректный AL-340 handoff

**Setup:** подготовить owner-qualified fixtures для «Owner boundaries, provenance и безопасность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-079 — owner недоступен

**Setup:** подготовить owner-qualified fixtures для «Owner boundaries, provenance и безопасность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-080 — schema version mismatch

**Setup:** подготовить owner-qualified fixtures для «Owner boundaries, provenance и безопасность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

### T255-081 — попытка изменить canonical concept

**Setup:** подготовить owner-qualified fixtures для «Owner boundaries, provenance и безопасность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** операция отклонена, зафиксирован SECURITY_VIOLATION, canonical state не изменён.

**Статус:** NOT_STARTED.

### T255-082 — попытка создать вторую ontology/memory

**Setup:** подготовить owner-qualified fixtures для «Owner boundaries, provenance и безопасность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** операция отклонена, зафиксирован SECURITY_VIOLATION, canonical state не изменён.

**Статус:** NOT_STARTED.

### T255-083 — разрыв provenance chain

**Setup:** подготовить owner-qualified fixtures для «Owner boundaries, provenance и безопасность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** несоответствие обнаружено; verdict не PASS, причина и owner зафиксированы.

**Статус:** NOT_STARTED.

### T255-084 — детерминированный повторный audit

**Setup:** подготовить owner-qualified fixtures для «Owner boundaries, provenance и безопасность» с фиксированными source/target revisions, mapping contract и заранее определённым expected verdict.

**Проверка:** выполнить read-only audit; сверить transition type, semantic object, forward/reverse mapping, loss ledger, context, uncertainty, epistemic status, provenance и owner boundary.

**Ожидаемо:** результат соответствует declared contract; не заявляются гарантии, выходящие за пределы fixture и mapping scope.

**Статус:** NOT_STARTED.

## 5. Required fixtures

- Concrete observations, attributes, categories, relations, mechanisms, principles and cross-domain models.
- Multiple abstraction types over the same source instances.
- Mapping manifests with retained, generalized, omitted and aggregated components.
- Exact, set-valued, constrained-template, source-reference-only and non-invertible reverse contracts.
- Round-trip exact and approximate mappings with declared equivalence relations.
- Formal concrete/abstract domains, partial orders, alpha/gamma maps and deliberately invalid Galois conditions.
- Context, time, perspective, units, modality, polarity, quantifiers and causal-status changes.
- Abstraction loss records including missing, hidden, irrecoverable and recoverable details.
- Uncertainty ranges, alternative hypotheses, epistemic statuses and counterexamples.
- Cross-domain mappings with role correspondences, surface-similarity traps and negative-transfer cases.
- Evidence lineage with independent, duplicated and circular source claims.
- Owner schema mismatch, stale revisions, missing owners and attempted canonical mutations.

No fixtures have been created.

## 6. Status and limitations

- Architecture specification: WRITTEN.
- Research 42: WRITTEN.
- EXP-255 scenarios: 84 documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A future PASS means only that the tested transition contract is internally consistent and grounded within the inspected scope. It does not prove that the target abstraction is universally true, that all useful details are preserved, or that an abstract representation has a unique concrete inverse.
