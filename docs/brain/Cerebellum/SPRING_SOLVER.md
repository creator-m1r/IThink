# Винтовая пружина

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`SpringSolver.php`](../../../AGI_php/src/Brain/Cerebellum/SpringSolver.php).  
**Процедура runtime:** `cerebellum.spring_solver` версии `1.0.0`.  
**Источник переноса:** [`RitaSpring.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaSpring.php).  
**Тест:** `php AGI_php/tests/engineering_mechanics_capabilities.php`.

## Назначение

Расчёт винтовой цилиндрической пружины растяжения-сжатия: жёсткость, осадка, индекс, напряжение с коэффициентом Вальа и запас по явно заданному пределу среза.

## Вход

`['d' => мм (проволока), 'D' => мм (средний диаметр), 'n' => витков, 'G' => МПа, 'F' => Н, 'limits' => ['shear' => МПа]]`.

## Алгоритм

1. Проверки: `d > 0`, `D > 0`, `n > 0`, `G > 0`, `F > 0`; иначе отказы `d`, `D`, `n`, `G`, `F`.
2. Индекс `C = D/d`; при `C < 4` отказ `index` (формула Вальа не применяется).
3. Предел `limits.shear` должен быть положительным; иначе `limit`.
4. Жёсткость `c = G·d⁴/(8·D³·n)`; при `c <= 0` отказ `calculation`.
5. Осадка `f = F/c`.
6. Коэффициент Вальа `(4C−1)/(4C−4)`; напряжение `τ = 8·F·D/(π·d³)·(4C−1)/(4C−4)`; при `τ <= 0` отказ `calculation`.
7. Запас `n = limits.shear/τ`.

## Выход

`{ok, rate, deflection, index, stress, safety, error}`; при отказе все числовые поля `null`.

## Отказы

`d`, `D`, `n`, `G`, `F`, `index`, `limit`, `calculation`.

## Ограничения

- Пределы не выдумываются и берутся только из входа.
- Динамика, усталость и нелинейная характеристика пружины не рассчитываются.
- Метод `analyze` возвращает версионированный отчёт с `sql_used:false` и `input_mutated:false`.
