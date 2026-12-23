# Температурные напряжения стержня

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`ThermalStressSolver.php`](../../../AGI_php/src/Brain/Cerebellum/ThermalStressSolver.php).  
**Процедура runtime:** `cerebellum.thermal_stress` версии `1.0.0`.  
**Источник переноса:** [`RitaThermal.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaThermal.php).  
**Тест:** `php AGI_php/tests/engineering_mechanics_capabilities.php`.

## Назначение

Расчёт свободного температурного удлинения стержня и температурных напряжений/усилий при закреплении.

## Вход

`['L' => мм, 'A' => мм², 'E' => МПа, 'alpha' => 1/К, 'dT' => К, 'fix' => 'free|both|one', 'limit' => МПа]`.

## Алгоритм

1. Проверки: `L > 0`, `A > 0`, `E > 0`, `alpha >= 0`, `fix` из `free|both|one`; для `both` требуется `limit > 0`. Коды: `L`, `A`, `E`, `alpha`, `fix`, `limit`.
2. Удлинение `ΔL = alpha·dT·L`.
3. Напряжение: для `both` `σ = −E·alpha·dT`; для `free` и `one` `σ = 0`.
4. Усилие `N = σ·A`.
5. Запас `n = limit/|σ|`, если `|σ| > 1e-12`, иначе `null`.
6. Значения с модулем меньше `1e-12` приводятся к `0.0`; `safety` — тоже.

## Выход

`{ok, elongation, stress, force, safety, error}`; при отказе числовые поля `null`.

## Отказы

`L`, `A`, `E`, `alpha`, `fix`, `limit`, `calculation`.

## Ограничения

- Только линейное температурное расширение при равномерном изменении температуры.
- Для свободного и одностороннего закрепления запас не рассчитывается (`null`).
- Метод `analyze` возвращает версионированный отчёт с `sql_used:false` и `input_mutated:false`.
