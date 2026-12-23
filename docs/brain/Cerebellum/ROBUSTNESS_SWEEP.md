# Чувствительность и запас устойчивости конструкции

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`RobustSensitivitySweep.php`](../../../AGI_php/src/Brain/Cerebellum/RobustSensitivitySweep.php).  
**Процедура runtime:** `cerebellum.robustness_sweep` версии `1.0.0`.  
**Источник переноса:** [`RitaRobustSweep.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaRobustSweep.php).  
**Тест:** `php AGI_php/tests/engineering_core_capabilities.php`.

## Назначение

Многомерный анализ чувствительности и запас устойчивости: условия предельного состояния `g_k(x)` задаются выражениями над переменными конструкции; знак `g_k <= 0` — условие выполнено, `g_k > 0` — нарушено. Вычисляются якобиан `J[k][i]=dg_k/dx_i`, логарифмические чувствительности (эластичности) `S_ki=(x_i/g_k)·dg_k/dx_i`, вклад `|S|` и перегрузочная проверка. Выражения вычисляет существующий [`ExpressionEvaluator`](../../../AGI_php/src/Brain/Cerebellum/ExpressionEvaluator.php) (замена исходного `RitaExpression` с тем же набором функций).

## Вход

- `model.variables` (или `vars`/`x`): список `{name, value|nominal|x, kind?, step?}` или карта `name=>value`.
- `model.constraints` (или `limits`/`g`): список `{name, expression|expr|g, kind?}` или карта `name=>expression`.
- `model.loads` — явный список имён нагрузок; иначе все переменные с `kind='load'`.
- Пороги: `load_factor` по умолчанию `0.2`, `robust_margin` по умолчанию `0.1` (`options` приоритетнее `model`).
- `operation`: `sweep`, `overload`, `number`; `value` для `number`.

## Алгоритм

1. Проверка переменных/условий; дубликаты имён → `variable.duplicate`/`constraint.duplicate`; пустые наборы → `variables`/`constraints`; ошибки формата → `variable.<i>[.name|.value|.step]`, `constraint.<i>[.name|.expression]`.
2. Каждое выражение условия ссылается только на объявленные переменные; иначе `constraint.<name>.variable`. Ошибка разбора → `constraint.<name>.expression`.
3. Значения `g_k` в базовой точке; исключение → `constraint.<name>.expression`.
4. Центральная конечная разность по каждой переменной с шагом `step` или `max(|value|·1e-5, 1e-7)`; ошибка вычисления → `constraint.<name>.evaluate`.
5. Градиенты и эластичности: при `|g|<=1e-12` или `|x|<=1e-12` эластичность `null`; вклад `share=|S|/Σ|S|`; сортировка по убыванию `|S|`, затем по имени условия и переменной.
6. Перегрузка: масштабы `1+factor` и `1−factor`; условия пересчитываются, возвращаются значения, запасы, флаг прохождения и определяющее условие.
7. Линейная оценка запаса: наклон `slope_k=Σ_{load} dg_k/dx_i·x_i`; для `slope>0` резерв `margin/slope`, для `slope<0` — `margin/(−slope)`, берётся минимум.
8. Статус: `violated` при нарушенном условии; `fragile` при выполненном условии и резерве ниже `robust_margin`; иначе `robust`.
9. Любое необработанное исключение → `calculation error`.

## Выход

`sweep`: `{ok, error, warnings, variables, constraints, jacobian, gradients, loads, overload, robustness}`.  
`overload`: сокращённое представление `{ok, error, factor, loads, overload, robustness}`.  
`number`: десятичная строка без экспоненты (нуль при `|v|<1e-12`).  
`analyze` возвращает `{format:'ithink-robustness-sweep/1', operation, result, sql_used:false, input_mutated:false}`.

## Ограничения

- Численная производная зависит от шага; для разрывных выражений линейная оценка может быть неточной.
- Пороги и выражения передаются данными; нормативные значения не встроены.
- Результат — кандидатный расчёт; решение о надёжности конструкции остаётся за инженером/человеком.
