# EXP-126 — Размерная цепь 1D, извлечение цепей сборки и подбор посадок

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённая возможность

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Размерная цепь 1D, извлечение цепей сборки, подбор посадок ГОСТ 25346 | [`ToleranceChainSolver.php`](../../../AGI_php/src/Brain/Cerebellum/ToleranceChainSolver.php) | Cerebellum | `cerebellum.tolerance_chain` | [TOLERANCE_CHAIN.md](TOLERANCE_CHAIN.md) |

Каталог содержит **84** встроенных процедуры.

## 2. Происхождение

Исходный файл остаётся неизменяемым в `AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/`:

- `RitaToleranceChain.php` — `solve`, `run`, `links`, `bounds`, `units`, `fromUnits`, `fail`, `mode`, `scatterMap`, `linkScatter`, `risk`, `twoSidedTail`, `erf`, `extract`, `solveAssembly`, `chainProbReject`, `selectFits`, `selectFitsRun`, `kindMatches`, `fitsFor`, `numOrNull`, `extractRun`, `feature`, `edgesForAxis`, `findCycles`, `walkTree`, `cycleWalk`, `chainFromWalk`, `extractFail`.

Исходные проверки: `source/tests/rita-tolerance-chain.test.mjs`, `source/tests/rita-tolerance.test.mjs` (сценарии цепей, извлечения, вероятностного расчёта и посадок; сценарии порта/памяти и `RitaRobustSweep` относятся к другим компонентам и не дублировались).

### Явные адаптации и сохранённые границы

1. Класс перенесён в `Cerebellum` с нейтральным именем; зависимости от памяти/SQL у исходного класса отсутствовали, поэтому справочник посадок передаётся явным массивом `catalog`. SQL, PDO и файлы не открываются.
2. Добавлен чистый версионированный метод `analyze(array $input)` с операциями `solve`, `extract`, `solve_assembly`, `select_fits` и ответом `{format:'ithink-tolerance-chain/1', operation, result, sql_used:false, input_mutated:false}`; исходные методы расчёта сохранены с прежней семантикой.
3. Сохранены все формулы, режимы, допуски, коэффициенты и коды отказов: `SCALE=1e9`, `EPS=1e-12`, `MODE_MIN_MAX`, `MODE_PROBABILISTIC`, `SCATTER` (`normal/gauss`, `uniform/equal`, `triangular/triangle`), `RISK_DEFAULT=3.0`, приближение `erf`, `CHAIN_MATE_KINDS`, округление и `intdiv`, коды `empty chain`, `mode`, `negative tolerance`, `link {i}: ...`, `gap_*`, `input`, `part.*`, `mate.*`, `link.tolerance`, `calculation error`.
4. Процедура `cerebellum.tolerance_chain` зарегистрирована в `InternalProcedureCatalog` и вызывается через `UnifiedMindRuntime`; автоматического повышения знаний и внешних действий нет.

## 3. Локальная проверка

```bash
php -l AGI_php/src/Brain/Cerebellum/ToleranceChainSolver.php
php -l AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php
php -l AGI_php/tests/tolerance_chain_capabilities.php
php AGI_php/tests/tolerance_chain_capabilities.php
php AGI_php/tests/run.php
php AGI_php/bin/source-snapshot-inventory.php \
  --verify=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json
```

## 4. Фактические результаты

- PHP lint нового класса, каталога процедур и теста: `No syntax errors detected`.
- `php AGI_php/tests/tolerance_chain_capabilities.php`: `PASS: tolerance chain capability fixtures.` Покрыты: цепь 50−20−20 (номинал 10, `es=0.2`, `ei=0`, допуск 0.2, пределы 10…10.2, `pass`), выход за `gap_max`, вероятностный расчёт ГОСТ 16320 (`sigma`, `T_delta`, `es/ei`, `prob_reject≈0.0027`), пользовательские `risk`/`scatter` и неизвестное распределение, отсутствие пределов, пустая цепь, отрицательный допуск, пределы вторым аргументом, отказы режима/границ/знака/чисел; извлечение цепи «корпус—вал» (`nominal=0.5`, `es=0.15`, `ei=-0.15`, `tolerance=0.3`, 4 звена, знаки `+1/-1`), `solveAssembly` (проход/отказ по нижней и верхней границе), две независимые цепи, ось `y`, сопряжение `distance` со смещением, дерево без контуров, разноосные сопряжения, коды отказов извлечения без кириллицы, вероятностная сборка, подбор посадок (`H7/g6`, `H7/k6`, `H7/p6`, фильтры по виду/классам/цели, мм→мкм, предупреждения о плохих строках, посадки из сопряжений сборки и явных `fit_requests`), чистота и валидация `analyze`, регистрация и исполнение процедуры через единый runtime без предложений памяти и внешних действий.
- Все capability/unified тесты: PASS (38 файлов).
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде: 0.
- `MANIFEST_VERIFIED`, `checked_files=5831`, `expected_files=5831`, `errors=[]`.
- Проверка markdown-ссылок: все относительные, абсолютных и битых нет.

## 5. Границы

- Не перенесены тяжёлые МКЭ-решатели (`RitaFrameSolver`, `RitaFrame3DSolver`, `RitaShaftSolver`, `RitaJointSolver`, `RitaShellVesselSolver`, `RitaFlowThermalSolver`, `RitaDimsFull`) и организационные/языковые компоненты (`RitaSystem`, `RitaProblem`, `RitaSeek`, `RitaPersonMap`, `RitaHypothesisDesk`, `RitaHypothesisLab`, `RitaSelfLearn`, `RitaVerifyClaim`).
- Расчёты являются кандидатными результатами; они не подтверждают нормативное проектирование, сертификацию, безопасность или готовность к применению без инженерной проверки.
- Внешние действия, исполнение SQL-снимка, автоматическое повышение знаний и запись в долговременную память не выполняются.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
