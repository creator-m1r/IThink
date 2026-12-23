# EXP-127 — Размерный анализ выражений: базовая проверка и полный SI-аудит

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённая возможность

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Базовая проверка размерностей выражений, разбор и вывод размерностей | [`DimensionsSolver.php`](../../../AGI_php/src/Brain/Cerebellum/DimensionsSolver.php) | Cerebellum | `cerebellum.dimensions_check` | [DIMENSIONS.md](DIMENSIONS.md) |
| Полный SI-размерный анализ, обратный вывод, эмпирические коэффициенты и аудит доменов | [`FullDimensionsSolver.php`](../../../AGI_php/src/Brain/Cerebellum/FullDimensionsSolver.php) | Cerebellum | `cerebellum.dimensions_audit` | [FULL_DIMENSIONS.md](FULL_DIMENSIONS.md) |

Каталог содержит **86** встроенных процедур.

## 2. Происхождение

Исходные файлы остаются неизменяемыми в `AGI_php/knowledge/source_snapshot/source/`:

- `brain/knowledge/rules/RitaDims.php` — `RitaDims::fromRows`, `parseDim`, `show`, `norm`, `unitsOf`, `ofUnit`, `check`, `peek`, `eat`, `sum`, `same`, `prod`, `pow`, `unary`, `primary`, `call`.
- `brain/competences/engineering/solvers/RitaDimsFull.php` — `RitaDimsFull::fromRows`, `parseDim`, `show`, `norm`, `eq`, `unitsOf`, `ofUnit`, `resolve`, `check`, `empReport`, `auditAll`, `propagate`, `auditDomain`, `parseMap`, `exprVars`, `hasLiteral`, `parse`, `peek`, `eat`, `pSum`, `pProd`, `pPow`, `pUnary`, `pPrimary`, `evalNode`, `evalBin`, `same`, `evalCall`, `derivative`, `forceNode`, `forceBin`, `forceCall`, `numValue`, `forceable`, `freeVars`, `isNumLike`.

Исходные проверки: `source/tests/rita-dims.test.mjs` (сценарии `F*v/1000` ok, `F/v` mismatch, `L+t` inner, `sqrt(L*L)+100` ok, `0.3` ok, `q*9.81*h` mismatch без констант и ok/mismatch с включёнными константами), `source/tools/dims.php`, `source/tools/engineer-invariants.php`, `source/kb/99-brain-dims.sql` (единицы и константы `9.81`/`9.8`/`9.80665` → `L1 T-2`), `source/brain/knowledge/rules/README.md`.

### Явные адаптации и сохранённые границы

1. Оба класса перенесены в `Cerebellum` с нейтральными именами `DimensionsSolver` и `FullDimensionsSolver`; зависимости от памяти/SQL/файлов у исходников отсутствовали, поэтому строки единиц, констант и эмпирических коэффициентов передаются явными массивами `{key_name, dir}`. SQL, PDO и файлы не открываются.
2. Добавлены чистые версионированные методы `analyze(array $input)` с операциями `check`, `parse_dim`, `show`, `units_of`, `of_unit` (базовый) и дополнительными `audit_all`, `audit_domain`, `expr_vars` (полный) и ответом `{format, operation, result, sql_used:false, input_mutated:false}` (`ithink-dimensions/1`, `ithink-dimensions-full/1`). Каждый вызов полного анализатора создаёт свежий экземпляр из переданных строк, чтобы состояние вызовов не протекало.
3. Различия исходных классов сохранены: `parseDim` базового принимает любую заглавную ось, полного — только `BASE`; порядок `show` различается (ключи массива против порядка `BASE`); `check` базового возвращает `const` без `coefficient`/`inferred`/`empirical`, полного — все четыре поля; базовый `ifz`/`pow`/`tab`/производные не поддерживает, полный поддерживает.
4. Сохранены все ветви и коды: `BASE=['M','L','T','K','A']`, `norm` с порогом `1e-9` и округлением до 6 знаков, `eq` с допуском `1e-6`, `show` (`?`, `1`), ошибки `dims.expect`, `dims.tail`, `dims.end`, `dims.token`, `dims.empty`, статусы `ok|mismatch|inner|unknown|no_unit`, скрытые константы только при `consts=true`, эмпирические коэффициенты и `empReport`, предложение `coefficient` как разность `want-got`, обратный вывод `forceNode/forceBin/forceCall` до 6 попыток в `check` и до 4 в `propagate`, аудит до 24 проходов, свободный масштаб `[]` с записью в `assumed`.
5. Процедуры `cerebellum.dimensions_check` и `cerebellum.dimensions_audit` зарегистрированы в `InternalProcedureCatalog` и вызываются через `UnifiedMindRuntime`; автоматического повышения знаний и внешних действий нет.

## 3. Локальная проверка

```bash
php -l AGI_php/src/Brain/Cerebellum/DimensionsSolver.php
php -l AGI_php/src/Brain/Cerebellum/FullDimensionsSolver.php
php -l AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php
php -l AGI_php/tests/dimensions_capabilities.php
php AGI_php/tests/dimensions_capabilities.php
php AGI_php/tests/run.php
php AGI_php/bin/source-snapshot-inventory.php \
  --verify=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json
```

## 4. Фактические результаты

- PHP lint обоих новых классов, каталога процедур и теста: `No syntax errors detected`.
- `php AGI_php/tests/dimensions_capabilities.php`: `PASS: dimensions capability fixtures.` Покрыты: последовательность исходного теста для базового и полного классов, ошибки суммы `L+t`, размерность `F/v`, ошибки парсинга и пустого выражения, отсутствующие переменные и правило `x+1`, числовой литерал `0.3` и `const`, отсутствие единицы результата `no_unit`, неизвестная единица переменной, тригонометрические/логарифмические ошибки, `sqrt`/степени/`**`, `min/max/abs/round/floor/ceil`, неизвестные функции базового класса, `parseDim`/`show`/`ofUnit`/`unitsOf`, размерности-массивы в `var_units`; полный класс — все функции (`asin`, `atan2`, `hypot`, `cbrt`, `pow`, `sign`, `step`, `ifz`, `tab`, `min/max`, округления, `exp/ln/log/log10`, пустые `min/hypot`, `tab` с 3 аргументами и менее), `deriv/d/partial/dd` и ошибки арности, обратный вывод (`tube_od - 2*tube_wall`, `a + b`, `a * k`, степень), скрытые константы и `empirical`, предложение и применение коэффициента `49.5`, отсутствие предложения без литерала, `parseDim`/`show`/`unitsOf`/`ofUnit`/`exprVars`; аудит доменов с родителем и ребёнком (передача по `map`, префикс `prefix`, правила, свободный масштаб, выученные переменные, покрытие/проверка/статусы/ошибки/непокрытые/предположенные строки, `auditDomain`, `passes`), чистота и валидация `analyze`, регистрация и исполнение обеих процедур через единый runtime без предложений памяти и внешних действий.
- Все capability/unified тесты: PASS (39 файлов).
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде: 0.
- `MANIFEST_VERIFIED`, `checked_files=5831`, `expected_files=5831`, `errors=[]`.
- Проверка markdown-ссылок: все относительные, абсолютных и битых нет.

## 5. Границы

- Не перенесены тяжёлые МКЭ-решатели (`RitaFrameSolver`, `RitaFrame3DSolver`, `RitaShaftSolver`, `RitaJointSolver`, `RitaShellVesselSolver`, `RitaFlowThermalSolver`) и организационные/языковые компоненты (`RitaSystem`, `RitaProblem`, `RitaSeek`, `RitaPersonMap`, `RitaHypothesisDesk`, `RitaHypothesisLab`, `RitaSelfLearn`, `RitaVerifyClaim`).
- Размерный анализ проверяет только показатели базовых осей `M,L,T,K,A`; масштаб единиц и коэффициенты перевода не проверяются, если не заданы явными строками констант/эмпирических коэффициентов.
- Обратный вывод, свободный масштаб и предложение коэффициента являются гипотезами размерностей, а не доказательством корректности формулы; совпадение размерностей не подтверждает научную истинность, численную правильность, сертификацию или безопасность.
- Внешние действия, исполнение SQL-снимка, автоматическое повышение знаний и запись в долговременную память не выполняются.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
