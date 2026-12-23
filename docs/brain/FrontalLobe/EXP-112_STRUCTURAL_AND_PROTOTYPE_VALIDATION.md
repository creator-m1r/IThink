# EXP-112 — Структурные, причинные и прототипные возможности

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённые возможности

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Декомпозиция понятия | [`PartDecompositionEngine.php`](../../../AGI_php/src/Brain/ParietalLobe/PartDecompositionEngine.php) | ParietalLobe | `parietal.decompose_concept` | [PART_DECOMPOSITION.md](../ParietalLobe/PART_DECOMPOSITION.md) |
| Выравнивание слотов прототипов | [`PrototypeSlotAligner.php`](../../../AGI_php/src/Brain/ParietalLobe/PrototypeSlotAligner.php) | ParietalLobe | `parietal.prototype_slot_align` | [PROTOTYPE_SLOT_ALIGNMENT.md](../ParietalLobe/PROTOTYPE_SLOT_ALIGNMENT.md) |
| Цепь механизма | [`MechanismChainReasoner.php`](../../../AGI_php/src/Brain/FrontalLobe/MechanismChainReasoner.php) | FrontalLobe | `frontal.mechanism_chain` | [MECHANISM_CHAIN_REASONING.md](MECHANISM_CHAIN_REASONING.md) |
| Удаление части (контрфакт) | [`CounterfactualPartRemoval.php`](../../../AGI_php/src/Brain/FrontalLobe/CounterfactualPartRemoval.php) | FrontalLobe | `frontal.counterfactual_removal` | [COUNTERFACTUAL_PART_REMOVAL.md](COUNTERFACTUAL_PART_REMOVAL.md) |
| Ворота готовности прототипа | [`PrototypeReadinessGate.php`](../../../AGI_php/src/Brain/FrontalLobe/PrototypeReadinessGate.php) | FrontalLobe | `frontal.proto_readiness` | [PROTOTYPE_READINESS_GATE.md](PROTOTYPE_READINESS_GATE.md) |
| Свёртка суперпозиции | [`SuperpositionCollapseEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/SuperpositionCollapseEngine.php) | FrontalLobe | `frontal.superposition_collapse` | [SUPERPOSITION_COLLAPSE.md](SUPERPOSITION_COLLAPSE.md) |

Все шесть возможностей добавлены в [`InternalProcedureCatalog.php`](../../../AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php). Каталог содержит **23** встроенные процедуры.

## 2. Происхождение

Исходные файлы остаются неизменяемыми в `AGI_php/knowledge/source_snapshot/source/` и подтверждены манифестом `FULL_TRANSFER_MANIFEST.json`:

- [`brain/reasoning/RitaDecompose.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaDecompose.php) — декомпозиция, приоритет собственных связей, контекст материала, неделимые и неизвестные листья, бюджет шагов.
- [`brain/reasoning/RitaMechanism.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaMechanism.php) — члены системы, исключение происхождения, внешние причины, самая длинная цепь, тай-брейк по различным частям.
- [`brain/reasoning/RitaRemove.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaRemove.php) — часть целого, существенные признаки, альтернатива по соседям, потерянные назначения, обрыв механизма.
- [`brain/reasoning/proto/RitaProtoReadiness.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/proto/RitaProtoReadiness.php) — ворота слотов, доказательности, насыщения, источников и `unfound`.
- [`brain/reasoning/proto/RitaSlotAligner.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/proto/RitaSlotAligner.php), [`RitaSlotCandidate.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/proto/RitaSlotCandidate.php), [`RitaSlotSpec.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/proto/RitaSlotSpec.php) — выравнивание слотов, функциональные роли, свободный кандидат `none`, конфликты.
- [`brain/reasoning/proto/RitaSuperposition.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/proto/RitaSuperposition.php) — унарная фильтрация, AC-3, детерминированный A*, рецепты, доли, отклонение, `needs_mutation`.

### Явные адаптации и сохранённые границы

1. Все зависимости от SQL-памяти и мира заменены явными входными структурами; скрытых запросов к БД нет.
2. Адаптация `RitaRemove`: при запросе подтипа удаляемой части (`isa(part, p)`) совпадением считается хранимая часть `p`, чтобы корректно исключить её из остатка. Это явно зафиксировано в [спецификации](COUNTERFACTUAL_PART_REMOVAL.md).
3. `PrototypeSlotAligner`: `alphas` с отрицательным числом приводятся к нулю (как в исходном `max(0.0, ...)`), неизвестный ключ родителя отклоняется; `isa` BFS ограничен явным бюджетом 4096 с флагом исчерпания.
4. `PrototypeReadinessGate`: правила по умолчанию сохранены (`0.8`, `0.1`, `4`), но поступают как явные данные; SQL-таблица правил не используется.
5. `SuperpositionCollapseEngine`: `portRules` принимаются только как явный список дуг; объектные поставщики и SQL-нормы `rita_proto_weight` заменены `options` (`max_prototypes`, `max_nodes`, `adapter_weight`). Защита очереди AC-3 вместо молчаливого останова выставляет `arc_queue_guard_exhausted`.
6. Ни один компонент не выбирает победителя, не повышает знания до факта, не выполняет внешних действий и не запускает мутацию.

## 3. Локальная проверка

Команды (PHP CLI, локально, GitHub Actions не запускались):

```bash
php -l AGI_php/src/Brain/ParietalLobe/PartDecompositionEngine.php
php -l AGI_php/src/Brain/ParietalLobe/PrototypeSlotAligner.php
php -l AGI_php/src/Brain/FrontalLobe/MechanismChainReasoner.php
php -l AGI_php/src/Brain/FrontalLobe/CounterfactualPartRemoval.php
php -l AGI_php/src/Brain/FrontalLobe/PrototypeReadinessGate.php
php -l AGI_php/src/Brain/FrontalLobe/SuperpositionCollapseEngine.php
php -l AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php
php AGI_php/tests/structural_and_prototype_capabilities.php
php AGI_php/tests/run.php
```

Результаты фиксируются в разделе 4 после полного локального прогона.

## 4. Фактические результаты

- PHP lint всех новых файлов и каталога процедур: `No syntax errors detected`.
- `php AGI_php/tests/structural_and_prototype_capabilities.php`: `PASS: structural and prototype capabilities fixtures.`
- Все 33 capability/unified тестов: PASS (включая новый тест).
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- Метаданные единого runtime: `automatic_fact_promotion=false`, `external_action_authorized=false`, proposals total = 0 для чистых процедур.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде: 0.
- Проверка markdown-ссылок: 1036 проверено, `absolute_links=0`, `broken_links=0`.

## 5. Границы

- `SuperpositionCollapseEngine` не подключает портовый граф из БД; оператор мутации реализован отдельно в [`PrototypeMutationOperator`](PROTOTYPE_MUTATION_OPERATOR.md) и подключается необязательным блоком `mutation` (см. [EXP-113](EXP-113_CALIBRATION_AND_DECISION_VALIDATION.md)).
- `MechanismChainReasoner` не выводит причинные рёбра из текста и не проверяет их научную истинность.
- Компоненты не подключены к генерации внешних ответов или действий; они доступны как внутренние процедуры единого runtime.
