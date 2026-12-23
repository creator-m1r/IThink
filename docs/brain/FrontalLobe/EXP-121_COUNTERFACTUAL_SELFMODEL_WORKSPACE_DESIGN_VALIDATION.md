# EXP-121 — Контрфактические опыты, самомодель, рабочее пространство и планирование опытов

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённые возможности

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Контрфактические опыты и причинный каскад | [`CounterfactualExperimentEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/CounterfactualExperimentEngine.php) | FrontalLobe | `frontal.counterfactual_experiment` | [COUNTERFACTUAL_EXPERIMENTS.md](COUNTERFACTUAL_EXPERIMENTS.md) |
| Самомодель по опыту и навыкам | [`SelfModelEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/SelfModelEngine.php) | FrontalLobe | `frontal.self_model` | [SELF_MODEL.md](SELF_MODEL.md) |
| Глобальное рабочее пространство | [`GlobalWorkspaceAttention.php`](../../../AGI_php/src/Brain/FrontalLobe/GlobalWorkspaceAttention.php) | FrontalLobe | `frontal.global_workspace` | [GLOBAL_WORKSPACE_ATTENTION.md](GLOBAL_WORKSPACE_ATTENTION.md) |
| Планирование опытов и анализ измерений | [`ExperimentDesignEngine.php`](../../../AGI_php/src/Brain/Cerebellum/ExperimentDesignEngine.php) | Cerebellum | `cerebellum.experiment_design` | [EXPERIMENT_DESIGN.md](../Cerebellum/EXPERIMENT_DESIGN.md) |

Каталог содержит **59** встроенных процедур.

## 2. Происхождение

Исходные файлы остаются неизменяемыми в `AGI_php/knowledge/source_snapshot/source/`:

- [`brain/core/conscious/RitaCounterfactual.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/core/conscious/RitaCounterfactual.php) — `sweep`, `compare`, `thresholdScan`, `ripple`, `knockout`.
- [`brain/core/conscious/RitaSelfModel.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/core/conscious/RitaSelfModel.php) — `summary`, `sayCode`, `vars`, `skills`, `skill`.
- [`brain/core/conscious/RitaGlobalWorkspace.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/core/conscious/RitaGlobalWorkspace.php) — вес коалиций, `submit`, `refresh`, `focus`, `items`, `salience`, `bestOf`, `resolve`, `defer`, `prune`, `snapshot`, `subscribers`, `auction`, `broadcast`, `lastBroadcast`.
- [`brain/decision/choose/RitaLabDirector.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/choose/RitaLabDirector.php) — `corners`, `lhs`, `evaluate`, `dichotomy`, `boxBehnken`, `fitQuadratic`, `predictQuadratic`, `meshConvergence`, `refineMesh`, `kinematicsAngles`, `kinematicsVerdict`, `record`, `recordKinematics`, `finish`, `plan`, `recent`.

### Явные адаптации и сохранённые границы

1. Все SQL-таблицы, файлы, shell-вызовы, внешние мосты и callable-зависимости заменены явными входными данными и состоянием; ни один компонент не открывает БД, не запускает опыты и не изменяет мир.
2. `CounterfactualExperimentEngine` использует перенесённый `DynamicsSceneSimulator` для прогонов; журнал динамики не ведётся, среды и процессы проверяются по явным данным. `thresholdScan` сохраняет адаптивный шаг и правило смены исхода.
3. `SelfModelEngine` использует перенесённый `SelfReliabilityCalibrator`; счётчики калибровки, метки задач, навыки и доступные порты задаются явно. Реестр портов не интроспектируется.
4. `GlobalWorkspaceAttention` хранит коалиции, историю широковещания и параметры внимания в явном состоянии; порты-подписчики и доставка не вызываются, заявки задаются явным списком `bids`. Начальные имена подписчиков нейтрализованы (`analysis|planning|learning`).
5. `ExperimentDesignEngine` сохраняет планы в `state.plans` без БД; callable-предикат дихотомии заменён явными интервалами допустимости; дата/время записи передаётся явно через `now` для воспроизводимости id.
6. Процедуры `frontal.counterfactual_experiment`, `frontal.self_model`, `frontal.global_workspace`, `cerebellum.experiment_design` зарегистрированы в `InternalProcedureCatalog` и вызываются через `UnifiedMindRuntime`.

## 3. Локальная проверка

```bash
php -l AGI_php/src/Brain/FrontalLobe/CounterfactualExperimentEngine.php
php -l AGI_php/src/Brain/FrontalLobe/SelfModelEngine.php
php -l AGI_php/src/Brain/FrontalLobe/GlobalWorkspaceAttention.php
php -l AGI_php/src/Brain/Cerebellum/ExperimentDesignEngine.php
php -l AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php
php -l AGI_php/tests/counterfactual_selfmode_workspace_design_capabilities.php
php AGI_php/tests/counterfactual_selfmode_workspace_design_capabilities.php
php AGI_php/tests/run.php
php AGI_php/bin/source-snapshot-inventory.php \
  --verify=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json
```

## 4. Фактические результаты

- PHP lint новых и изменённых файлов: `No syntax errors detected` для всех 6 файлов.
- `php AGI_php/tests/counterfactual_selfmode_workspace_design_capabilities.php`: `PASS: counterfactual, self-model, global workspace and experiment design capability fixtures.`
- Все 33 capability/unified теста: PASS.
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- `frontal.counterfactual_experiment`, `frontal.self_model`, `frontal.global_workspace`, `cerebellum.experiment_design` исполнены через единый runtime: статусы `COMPLETED`, `automatic_fact_promotion=false`, `external_action_authorized=false`, memory proposals = 0.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде: 0.
- `MANIFEST_VERIFIED`, `checked_files=5831`, `expected_files=5831`, `errors=[]`.
- Проверка markdown-ссылок: проверено 1454, `absolute_links=0`, `broken_links=0`.

## 5. Границы

- Не переносились: SQLite-журналы лаборатории/динамики, исполнение экспериментов через внешний мост, МКЭ-расчёт, вызов портов и доставка широковещания, файловые отчёты.
- `RitaSelfLearn`, `RitaVerifyClaim`, `RitaHypothesisDesk`, `RitaHypothesisLab` остаются не перенесёнными: они требуют явной адаптации парсера/лексикона, файловой истории или внешних измерителей.
- Планы, подгонки, приговоры и веса внимания остаются кандидатными расчётами; научная истинность, физическая корректность и разрешение действий не заявляются.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
