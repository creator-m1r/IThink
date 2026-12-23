# EXP-125 — Инженерное ядро: профили, концентраторы, балка на основании, матрица, чувствительность

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённые возможности

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Выбор сортаментного профиля | [`ProfilePickerSolver.php`](../../../AGI_php/src/Brain/Cerebellum/ProfilePickerSolver.php) | Cerebellum | `cerebellum.profile_picker` | [PROFILE_PICKER.md](PROFILE_PICKER.md) |
| Концентраторы напряжений и запас по ГОСТ 25.504 | [`StressConcentrationSolver.php`](../../../AGI_php/src/Brain/Cerebellum/StressConcentrationSolver.php) | Cerebellum | `cerebellum.stress_concentration` | [STRESS_CONCENTRATION.md](STRESS_CONCENTRATION.md) |
| Балка на упругом основании | [`ElasticFoundationBeamSolver.php`](../../../AGI_php/src/Brain/Cerebellum/ElasticFoundationBeamSolver.php) | Cerebellum | `cerebellum.elastic_foundation_beam` | [ELASTIC_FOUNDATION_BEAM.md](ELASTIC_FOUNDATION_BEAM.md) |
| Плотная матрица: Холецкий, QR, первая частота | [`DenseMatrix.php`](../../../AGI_php/src/Brain/Cerebellum/DenseMatrix.php) | Cerebellum | `cerebellum.dense_matrix` | [DENSE_MATRIX.md](DENSE_MATRIX.md) |
| Чувствительность и запас устойчивости | [`RobustSensitivitySweep.php`](../../../AGI_php/src/Brain/Cerebellum/RobustSensitivitySweep.php) | Cerebellum | `cerebellum.robustness_sweep` | [ROBUSTNESS_SWEEP.md](ROBUSTNESS_SWEEP.md) |

Каталог содержит **83** встроенных процедуры.

## 2. Происхождение

Исходные файлы остаются неизменяемыми в `AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/`:

- `RitaProfilePicker.php` — `series`, `filter`, `pick`, `normalize`, `load`, `stored`, `geometry`.
- `RitaStressConcentration.php` — `interpolate`, `featureOf`, `argumentOf`, `coefficients`, `safety`, `endurance`, `asymmetry`, `requiredSafety`, `coefFail`, `curves`, `loadCurves`, `clean`.
- `RitaBeamSolver.php` — `solve`, `run`, `addBand`, `getBand`, `setBand`, `solveBanded`, `clean`, `fail`.
- `RitaDenseMatrix.php` — `zeros`, `identity`, `diagonal`, `fromRows`, `size`, `get`, `set`, `add`, `copy`, `diagonalValues`, `rowNorm`, `maxAbs`, `toRows`, `matVec`, `mul`, `subarray`, `cholesky`, `choleskySolve`, `solveSymmetric`, `qr`, `qrSolve`, `rayleighQuotient`, `firstFrequency`, `startVector`.
- `RitaRobustSweep.php` — `sweep`, `overload`, `number`, `run`, `variables`, `constraints`, `gradients`, `loadNames`, `robustness`, `scenario`, `num`, `positive`, `fail`.

Также переиспользован уже перенесённый [`ExpressionEvaluator.php`](../../../AGI_php/src/Brain/Cerebellum/ExpressionEvaluator.php) (тот же разбор выражений и функции `min,max,round,floor,ceil,abs,sqrt,sin,cos,ifz,step,tab`, что и у исходного `RitaExpression`). Исходные проверки: `source/tests/rita-frame-solver.test.mjs`, `source/tests/rita-shaft-solver.test.mjs`, `source/tests/rita-beam-solver.test.mjs`, `source/tests/rita-tolerance.test.mjs`.

### Явные адаптации и сохранённые границы

1. Все классы перенесены в `Cerebellum` с нейтральными именами; привязка к памяти `RitaMemory` и SQL заменена явными массивами `profiles`, `curves`, `materials`, `asymmetry`, `allowable`; SQL/PDO/файлы не открываются.
2. Каждая возможность дополнена чистым версионированным методом `analyze(array $input)` (в `DenseMatrix` — статическим, приватный конструктор сохранён) с результатом `{format, operation, result, sql_used:false, input_mutated:false}`; исходные методы расчёта сохранены с прежней семантикой.
3. Сохранены все формулы, коды отказов, допуски и единицы: `TOL=1e-9` и коды `fatigue.*`; `BAND=2`, `TOL=1e-12` и коды `L,E,I,k,steps,end,load,calculation`; `TOL=1e-12` и `bad`-индекс механизма; `DEFAULT_LOAD_FACTOR=0.2`, `DEFAULT_ROBUST_MARGIN=0.1`, `REL_STEP=1e-5`, `FLOOR_STEP=1e-7`, `EPS=1e-12`, детерминированная сортировка и коды `variables`, `variable.*`, `constraints`, `constraint.*`.
4. В `ProfilePickerSolver` строки с `verified != 1` отбрасываются и в фильтре серии; заглушечные значения каталога (`<=1`) заменяются геометрией по исходным формулам. В `StressConcentrationSolver` строка материала/асимметрии/допуска ищется только среди подтверждённых; вне узлов кривой возвращается `null` без экстраполяции.
5. `RitaDenseMatrix` реализована на `SplFixedArray`; детерминированный начальный вектор обратной итерации сохранён (LCG seed `0x2545F491`).
6. Все пять процедур зарегистрированы в `InternalProcedureCatalog` и вызываются через `UnifiedMindRuntime`; автоматического повышения знаний и внешних действий нет.

## 3. Локальная проверка

```bash
for f in AGI_php/src/Brain/Cerebellum/{ProfilePickerSolver,StressConcentrationSolver,ElasticFoundationBeamSolver,DenseMatrix,RobustSensitivitySweep}.php \
  AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php \
  AGI_php/tests/engineering_core_capabilities.php; do php -l "$f"; done
php AGI_php/tests/engineering_core_capabilities.php
php AGI_php/tests/run.php
php AGI_php/bin/source-snapshot-inventory.php \
  --verify=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json
```

## 4. Фактические результаты

- PHP lint новых классов, каталога процедур и теста: `No syntax errors detected`.
- `php AGI_php/tests/engineering_core_capabilities.php`: `PASS: engineering core solver capability fixtures.` Покрыты: выбор 60x60x4/80x80x4, исключение неподтверждённых строк, нормализация, интерполяция `K_sigma`/`K_tau` в `r/d=0.075`, отказы `fatigue.*`, запас по ГОСТ 25.504 (изгиб+кручение, только изгиб, нулевая нагрузка, средние напряжения), балка на основании (бесконечная балка 2%, консоль 5%, коды отказов), матрица (Холецкий, механизм `bad`, первая частота, Рэлей, QR/`QᵀQ=I` и `QR=A`), чувствительность (якобиан, эластичности, доли, `robust/fragile/violated`, коды отказов), а также регистрация и исполнение всех 5 процедур через единый runtime.
- Все capability/unified тесты: PASS (37 файлов).
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде: 0.
- `MANIFEST_VERIFIED`, `checked_files=5831`, `expected_files=5831`, `errors=[]`.
- Проверка markdown-ссылок: все относительные, абсолютных и битых нет.

## 5. Границы

- Не перенесены тяжёлые МКЭ-решатели (`RitaFrameSolver`, `RitaFrame3DSolver`, `RitaShaftSolver`, `RitaJointSolver`, `RitaShellVesselSolver`, `RitaFlowThermalSolver`, `RitaToleranceChain`, `RitaDimsFull`) и организационные/языковые компоненты (`RitaSystem`, `RitaProblem`, `RitaSeek`, `RitaPersonMap`, `RitaHypothesisDesk`, `RitaHypothesisLab`, `RitaSelfLearn`, `RitaVerifyClaim`).
- Расчёты являются кандидатными результатами; они не подтверждают нормативное проектирование, сертификацию, безопасность или готовность к применению без инженерной проверки.
- Внешние действия, исполнение SQL-снимка, автоматическое повышение знаний и запись в долговременную память не выполняются.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
