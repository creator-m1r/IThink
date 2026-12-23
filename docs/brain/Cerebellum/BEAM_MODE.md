# Первая частота изгибных колебаний балки

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`BeamModeSolver.php`](../../../AGI_php/src/Brain/Cerebellum/BeamModeSolver.php).  
**Процедура runtime:** `cerebellum.beam_mode` версии `1.0.0`.  
**Источник переноса:** [`RitaBeamMode.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaBeamMode.php).  
**Тест:** `php AGI_php/tests/engineering_mechanics_capabilities.php`.

## Назначение

Оценка первой частоты изгибных колебаний балки по Рэлею для трёх закреплений.

## Вход

`['L' => мм, 'E' => МПа, 'I' => мм⁴, 'A' => мм², 'rho' => кг/мм³, 'end' => 'pinned|fixed-free|fixed-fixed']`.

## Алгоритм

1. Проверки: `L > 0`, `E > 0`, `I > 0`, `A > 0`, `rho > 0`, `end` из таблицы. Коды: `L`, `E`, `I`, `A`, `rho`, `end`.
2. `λ`: `π` для `pinned`, `1.8751` для `fixed-free`, `4.7300` для `fixed-fixed`.
3. `stiffness = E·I`, `massPerLength = rho·A`, `velocity = sqrt(1000·stiffness/massPerLength)`. Множитель `1000` переводит кг·м/с² в кг·мм/с².
4. `ω = λ²/L²·velocity`; при `ω <= 0` отказ `calculation`.
5. `f = ω/(2π)`.
6. Значения меньше `1e-12` по модулю приводятся к `0.0`.

## Выход

`{ok, lambda, omega, frequency, error}`; при отказе числовые поля `null`.

## Отказы

`L`, `E`, `I`, `A`, `rho`, `end`, `calculation`.

## Ограничения

- Только оценка первой формы по Рэлею; высшие формы и пространственная динамика не считаются.
- Единицы входа фиксированы: мм, МПа, кг/мм³; пересчёт единиц не выполняется.
- Метод `analyze` возвращает версионированный отчёт с `sql_used:false` и `input_mutated:false`.
