# EXP-113 — Мутация прототипов, эпистемическая калибровка, надёжность и полномочия решения

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённые возможности

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Оператор мутации прототипов | [`PrototypeMutationOperator.php`](../../../AGI_php/src/Brain/FrontalLobe/PrototypeMutationOperator.php) | FrontalLobe | `frontal.proto_mutate` | [PROTOTYPE_MUTATION_OPERATOR.md](PROTOTYPE_MUTATION_OPERATOR.md) |
| Эпистемическая калибровка | [`EpistemicCalibrationEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/EpistemicCalibrationEngine.php) | FrontalLobe | `frontal.epistemic_calibrate` | [EPISTEMIC_CALIBRATION.md](EPISTEMIC_CALIBRATION.md) |
| Надёжность по опыту | [`SelfReliabilityCalibrator.php`](../../../AGI_php/src/Brain/Cerebellum/SelfReliabilityCalibrator.php) | Cerebellum | `cerebellum.self_reliability` | [SELF_RELIABILITY_CALIBRATION.md](../Cerebellum/SELF_RELIABILITY_CALIBRATION.md) |
| Полномочия решения | [`DecisionAuthorityEvaluator.php`](../../../AGI_php/src/Brain/FrontalLobe/DecisionAuthorityEvaluator.php) | FrontalLobe | `frontal.decision_authority` | [DECISION_AUTHORITY.md](DECISION_AUTHORITY.md) |

Дополнительно `SuperpositionCollapseEngine` (`frontal.superposition_collapse`) получил необязательный блок `mutation`: при явной конфигурации оператор применяется к рецептам с `needs_mutation=true`, результат кладётся в `prototype['mutation']`, итоговые флаги — `mutation_configured`, `mutation_applied`.

Каталог содержит **27** встроенных процедур.

## 2. Происхождение

Исходные файлы остаются неизменяемыми в `AGI_php/knowledge/source_snapshot/source/`:

- [`brain/reasoning/proto/RitaProtoMutator.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/proto/RitaProtoMutator.php) — упорядоченные операторы `replace_neighbor`, `split`, `merge`, `invert`, `shift`, `needs_mutation` и `unhandled`.
- [`brain/decision/evaluate/RitaEpistemicCalib.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/evaluate/RitaEpistemicCalib.php) — `(s, c)` по семействам, `revise`, `chain`, `label`, `interval`, `propagate`, `honest`, `falsePrecision`.
- [`brain/decision/evaluate/RitaSelfCalibration.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/evaluate/RitaSelfCalibration.php) — счётчики исходов, приор и взвешенная надёжность, сортировка классов.
- [`brain/decision/choose/RitaDecisionAuthority.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/choose/RitaDecisionAuthority.php) — правила A0…A4, риск ожидаемой потери, EVI опыта, выбор действия, условие пересмотра.

### Явные адаптации и сохранённые границы

1. Все SQL-зависимости заменены явными входными данными: операторы мутации, соседи/роды/противоположности, правила полномочий, пороги, карта семейств источников, состояние счётчиков.
2. `EpistemicCalibrationEngine::propagate()` принимает PHP-callable и не экспортируется как JSON-операция runtime; остальные операции сериализуемы.
3. `SelfReliabilityCalibrator` не хранит SQL-строки и метку времени; запись возвращает новое состояние.
4. `DecisionAuthorityEvaluator` не ведёт журнал решений, не делает `flatten` ТЗ, каскадный пересмотр и `supersede`; реализованы классификация, риск, EVI, выбор действия и проверка одного набора условий пересмотра.
5. `PrototypeMutationOperator`: `siblings` ограничены первыми 8 элементами (как в источнике); неизвестное действие оператора — ошибка входа; при `disjoint_pairs` используется симметричное покрытие по `isa`.
6. Ни одна возможность не выбирает победителя, не подтверждает истину, не исполняет действие и не повышает факты.

## 3. Локальная проверка

```bash
php -l AGI_php/src/Brain/FrontalLobe/PrototypeMutationOperator.php
php -l AGI_php/src/Brain/FrontalLobe/EpistemicCalibrationEngine.php
php -l AGI_php/src/Brain/FrontalLobe/DecisionAuthorityEvaluator.php
php -l AGI_php/src/Brain/Cerebellum/SelfReliabilityCalibrator.php
php -l AGI_php/src/Brain/FrontalLobe/SuperpositionCollapseEngine.php
php -l AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php
php AGI_php/tests/calibration_and_decision_capabilities.php
php AGI_php/tests/run.php
```

## 4. Фактические результаты

- PHP lint новых и изменённых файлов: `No syntax errors detected`.
- `php AGI_php/tests/calibration_and_decision_capabilities.php`: `PASS: calibration and decision capabilities fixtures.`
- Все 33 capability/unified тестов: PASS.
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- `frontal.proto_mutate`, `frontal.epistemic_calibrate`, `cerebellum.self_reliability`, `frontal.decision_authority` исполнены через единый runtime: статусы `COMPLETED`, `automatic_fact_promotion=false`, `external_action_authorized=false`, memory proposals = 0.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде: 0.
- Проверка markdown-ссылок: 1080 проверено, `absolute_links=0`, `broken_links=0`.

## 5. Границы

- Не переносились: журнал решений и каскадный пересмотр, `RitaMethodDeterminize`, SQL-таблицы калибровки/опыта, UI и внешние адаптеры.
- Мутация не является исполняемым физическим действием и не заменяет научную проверку.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
