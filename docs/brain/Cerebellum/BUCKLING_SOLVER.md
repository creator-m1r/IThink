# Устойчивость одиночного стержня

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`BucklingSolver.php`](../../../AGI_php/src/Brain/Cerebellum/BucklingSolver.php).  
**Процедура runtime:** `cerebellum.buckling_solver` версии `1.0.0`.  
**Источник переноса:** [`RitaBuckling.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaBuckling.php).  
**Тест:** `php AGI_php/tests/engineering_mechanics_capabilities.php`.

## Назначение

Расчёт критической силы Эйлера, гибкости, критического напряжения и запаса для одиночного сжатого стержня с возможным ограничением по пределу текучести.

## Вход

`['L' => мм, 'E' => МПа, 'I' => мм⁴, 'A' => мм², 'end' => 'pinned|fixed-free|fixed-fixed|fixed-pinned', 'N' => Н, 'yield' => МПа (необязательно)]`.

## Алгоритм

1. Проверки: `L > 0`, `E > 0`, `I > 0`, `A > 0`, `end` из таблицы, `N > 0`. Коды: `L`, `E`, `I`, `A`, `end`, `N`.
2. Коэффициент приведения длины: `pinned=1`, `fixed-free=2`, `fixed-fixed=0.5`, `fixed-pinned=0.7`.
3. Приведённая длина `μ·L`.
4. `Pcr = π²·E·I/(μ·L)²`.
5. Радиус инерции `i = sqrt(I/A)`, гибкость `λ = μ·L/i`.
6. Критическое напряжение `σcr = Pcr/A`.
7. Если `yield > 0` и `σcr > yield`: `yield_limited = true`, запас `n = yield/N`; иначе `yield_limited = false`, запас `n = Pcr/N`.
8. Значения с модулем меньше `1e-12` приводятся к `0.0`.

## Выход

`{ok, mu, pcr, slenderness, critical_stress, safety, yield_limited, error}`; при отказе числовые поля `null`, `yield_limited=false`.

## Отказы

`L`, `E`, `I`, `A`, `end`, `N`, `calculation`.

## Ограничения

- Только одиночный стержень; глобальные собственные значения сооружения и геометрическая жёсткость не считаются.
- Ограничение текучестью применяется только при положительном `yield`.
- Метод `analyze` возвращает версионированный отчёт с `sql_used:false` и `input_mutated:false`.
