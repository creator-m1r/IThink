# Виброизоляция машины на упругих опорах

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`IsolationSolver.php`](../../../AGI_php/src/Brain/Cerebellum/IsolationSolver.php).  
**Процедура runtime:** `cerebellum.isolation_solver` версии `1.0.0`.  
**Источник переноса:** [`RitaIsolation.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaIsolation.php).  
**Тест:** `php AGI_php/tests/engineering_mechanics_capabilities.php`.

## Назначение

Расчёт собственной частоты, коэффициента демпфирования, отношения частот, коэффициента передачи силы и силы на основание для одномассовой модели виброизоляции.

## Вход

`['m' => кг, 'k' => Н/мм, 'c' => Н·с/мм, 'f' => Гц, 'rpm' => об/мин, 'F' => Н]`. Частота возбуждения: при наличии `f` используется `f`, иначе `rpm/60`.

## Алгоритм

1. Проверки: `m > 0`, `k > 0`, `c >= 0`; иначе `m`, `k`, `c`.
2. Если задано `f` (не `null`): требуется `f > 0`, иначе `f`; `freq = f`. Иначе если задано `rpm` (не `null`): требуется `rpm > 0`, иначе `rpm`; `freq = rpm/60`. Если нет ни одного — отказ `f`.
3. Приведение к СИ: `k_si = k·1000`, `c_si = c·1000`.
4. `ω = 2π·freq`, `ωn = sqrt(k_si/m)`; при `ωn <= 0` отказ `calculation`.
5. `ζ = c_si/(2·sqrt(k_si·m))`, `r = ω/ωn`, `twice = 2ζr`.
6. `denominator = (1−r²)² + twice²`.
7. Если `denominator <= 0` или (`ζ <= 0` и `|r−1| <= 1e-9`) — отказ `resonance`.
8. `T = sqrt((1 + twice²)/denominator)`.
9. `fn = ωn/(2π)`, `force = F·T`.

## Выход

`{ok, fn, zeta, ratio, transmissibility, force, error}`; при отказе числовые поля `null`.

## Отказы

`m`, `k`, `c`, `f`, `rpm`, `resonance`, `calculation`.

## Ограничения

- Одномассовая линейная гармоническая модель.
- Резонанс без демпфирования отклоняется явно, а не возвращает бесконечность.
- Метод `analyze` возвращает версионированный отчёт с `sql_used:false` и `input_mutated:false`.
