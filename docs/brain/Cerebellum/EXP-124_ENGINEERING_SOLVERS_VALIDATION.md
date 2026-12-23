# EXP-124 — Инженерные решатели механики (13 самостоятельных расчётов)

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённые возможности

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Геометрические характеристики сечений | [`SectionPropertiesSolver.php`](../../../AGI_php/src/Brain/Cerebellum/SectionPropertiesSolver.php) | Cerebellum | `cerebellum.section_properties` | [SECTION_PROPERTIES.md](SECTION_PROPERTIES.md) |
| Винтовая пружина | [`SpringSolver.php`](../../../AGI_php/src/Brain/Cerebellum/SpringSolver.php) | Cerebellum | `cerebellum.spring_solver` | [SPRING_SOLVER.md](SPRING_SOLVER.md) |
| Подшипник качения | [`BearingLifeSolver.php`](../../../AGI_php/src/Brain/Cerebellum/BearingLifeSolver.php) | Cerebellum | `cerebellum.bearing_life` | [BEARING_LIFE.md](BEARING_LIFE.md) |
| Температурные напряжения стержня | [`ThermalStressSolver.php`](../../../AGI_php/src/Brain/Cerebellum/ThermalStressSolver.php) | Cerebellum | `cerebellum.thermal_stress` | [THERMAL_STRESS.md](THERMAL_STRESS.md) |
| Устойчивость одиночного стержня | [`BucklingSolver.php`](../../../AGI_php/src/Brain/Cerebellum/BucklingSolver.php) | Cerebellum | `cerebellum.buckling_solver` | [BUCKLING_SOLVER.md](BUCKLING_SOLVER.md) |
| Усталость вала | [`FatigueSolver.php`](../../../AGI_php/src/Brain/Cerebellum/FatigueSolver.php) | Cerebellum | `cerebellum.fatigue_solver` | [FATIGUE_SOLVER.md](FATIGUE_SOLVER.md) |
| Первая частота изгибных колебаний балки | [`BeamModeSolver.php`](../../../AGI_php/src/Brain/Cerebellum/BeamModeSolver.php) | Cerebellum | `cerebellum.beam_mode` | [BEAM_MODE.md](BEAM_MODE.md) |
| Сварной угловой шов | [`WeldJointSolver.php`](../../../AGI_php/src/Brain/Cerebellum/WeldJointSolver.php) | Cerebellum | `cerebellum.weld_joint` | [WELD_JOINT.md](WELD_JOINT.md) |
| Шпоночное соединение | [`KeyJointSolver.php`](../../../AGI_php/src/Brain/Cerebellum/KeyJointSolver.php) | Cerebellum | `cerebellum.key_joint` | [KEY_JOINT.md](KEY_JOINT.md) |
| Виброизоляция машины | [`IsolationSolver.php`](../../../AGI_php/src/Brain/Cerebellum/IsolationSolver.php) | Cerebellum | `cerebellum.isolation_solver` | [ISOLATION_SOLVER.md](ISOLATION_SOLVER.md) |
| Болтовое соединение | [`BoltJointSolver.php`](../../../AGI_php/src/Brain/Cerebellum/BoltJointSolver.php) | Cerebellum | `cerebellum.bolt_joint` | [BOLT_JOINT.md](BOLT_JOINT.md) |
| Прямозубая цилиндрическая передача | [`GearSolver.php`](../../../AGI_php/src/Brain/Cerebellum/GearSolver.php) | Cerebellum | `cerebellum.gear_solver` | [GEAR_SOLVER.md](GEAR_SOLVER.md) |
| Контактные напряжения Герца | [`ContactStressSolver.php`](../../../AGI_php/src/Brain/Cerebellum/ContactStressSolver.php) | Cerebellum | `cerebellum.contact_stress` | [CONTACT_STRESS.md](CONTACT_STRESS.md) |

Каталог содержит **78** встроенных процедур.

## 2. Происхождение

Исходные файлы остаются неизменяемыми в `AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/`:

- `RitaSection.php` — `of`, `run`, `rect`, `circle`, `ring`, `ibeam`, `answer`, `clean`, `fail`.
- `RitaSpring.php` — `solve`, `run`, `fail`.
- `RitaBearing.php` — `solve`, `run`, `fail`.
- `RitaThermal.php` — `solve`, `run`, `clean`, `fail`.
- `RitaBuckling.php` — `solve`, `run`, `clean`, `fail`.
- `RitaFatigue.php` — `solve`, `run`, `safety`, `clean`, `fail`.
- `RitaBeamMode.php` — `solve`, `run`, `clean`, `fail`.
- `RitaWeldJoint.php` — `solve`, `run`, `fail`.
- `RitaKeyJoint.php` — `solve`, `run`, `fail`.
- `RitaIsolation.php` — `solve`, `run`, `fail`.
- `RitaBoltJoint.php` — `solve`, `run`, `fail`.
- `RitaGear.php` — `solve`, `run`, `fail`.
- `RitaContact.php` — `solve`, `run`, `fail`.

Документация исходника: `source/docs/84-ENG-SOLVERS.md`; исходные проверки: `source/tests/rita-{section,spring,bearing,thermal,buckling,fatigue,beam-mode,weld-joint,key-joint,isolation,bolt-joint,gear,contact}.test.mjs`.

### Явные адаптации и сохранённые границы

1. Каждый класс перенесён в отдел `Cerebellum` с нейтральным именем; `RitaSection::of` переименован в `SectionPropertiesSolver::solve` для единого контракта с остальными решателями. Все остальные методы расчёта и коды отказов сохранены без изменения смысла.
2. Каждый класс дополнен чистым версионированным методом `analyze(array $input)`, возвращающим `{format, operation:'solve', result, sql_used:false, input_mutated:false}`; исходный `solve` сохранён как основной расчёт. Исходный снимок не подключается к автозагрузке и не исполняется.
3. Сохранены все формулы, допущения единиц, условия отказов, значения по умолчанию, округление/очистка порогом (`1e-12` или `1e-9` для резонанса), выбор определяющего запаса `governing`, а также поведение `yield_limited` при ограничении текучестью.
4. Пределы прочности (`limits.*`, `limit`) не выдумываются: отсутствие положительного предела даёт отказ `limit`; в `ThermalStressSolver` отсутствие предела для `free`/`one` допустимо, для `both` — отказ `limit`.
5. SQL/PDO/файлы/внешние действия не используются; все входы передаются явными массивами.
6. Все 13 процедур зарегистрированы в `InternalProcedureCatalog` и вызываются через `UnifiedMindRuntime`.

## 3. Локальная проверка

```bash
for f in AGI_php/src/Brain/Cerebellum/*Solver.php \
  AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php \
  AGI_php/tests/engineering_mechanics_capabilities.php; do php -l "$f"; done
php AGI_php/tests/engineering_mechanics_capabilities.php
php AGI_php/tests/run.php
php AGI_php/bin/source-snapshot-inventory.php \
  --verify=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json
```

## 4. Фактические результаты

- PHP lint всех 13 новых классов, каталога процедур и теста: `No syntax errors detected`.
- `php AGI_php/tests/engineering_mechanics_capabilities.php`: `PASS: engineering mechanics solver capability fixtures.`
- Все 36 capability/unified тестов: PASS.
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- Все 13 процедур исполнены через единый runtime: статусы `COMPLETED`, `automatic_fact_promotion=false`, `external_action_authorized=false`, memory proposals = 0.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде: 0.
- `MANIFEST_VERIFIED`, `checked_files=5831`, `expected_files=5831`, `errors=[]`.
- Проверка markdown-ссылок: все относительные, абсолютных и битых нет.

## 5. Границы

- Перенесены только самостоятельные точечные решатели; тяжёлые МКЭ-решатели (`RitaFrameSolver`, `RitaFrame3DSolver`, `RitaShaftSolver`, `RitaBeamSolver`, `RitaJointSolver`, `RitaShellVesselSolver`, `RitaFlowThermalSolver`, `RitaRobustSweep`, `RitaToleranceChain`, `RitaDimsFull`, `RitaProfilePicker`, `RitaStressConcentration`) не входят в этот пакет.
- Расчёты являются кандидатными результатами; они не подтверждают нормативное проектирование, сертификацию, безопасность или готовность к применению без инженерной проверки.
- Внешние действия, исполнение SQL-снимка, автоматическое повышение знаний и запись в долговременную память не выполняются.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
