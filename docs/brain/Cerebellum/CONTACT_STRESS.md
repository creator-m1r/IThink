# Контактные напряжения Герца

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`ContactStressSolver.php`](../../../AGI_php/src/Brain/Cerebellum/ContactStressSolver.php).  
**Процедура runtime:** `cerebellum.contact_stress` версии `1.0.0`.  
**Источник переноса:** [`RitaContact.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaContact.php).  
**Тест:** `php AGI_php/tests/engineering_mechanics_capabilities.php`.

## Назначение

Расчёт контактной площадки, максимального давления, сближения (для шаров) и запаса по явно заданному пределу для трёх видов контакта.

## Вход

`['kind' => 'sphere-sphere|sphere-plane|cylinder-cylinder', 'F' => Н, 'E1' => МПа, 'E2' => МПа, 'nu1', 'nu2', 'R1' => мм, 'R2' => мм, 'L' => мм, 'limit' => МПа]`. Для `sphere-plane` радиус `R2` не требуется; для `cylinder-cylinder` требуется `L`.

## Алгоритм

1. Проверки: известный `kind`; `F > 0`; `E1,E2 > 0`; `−1 < nu1,nu2 < 0.5`; `R1 > 0`; для не-`sphere-plane` `R2 > 0`; для `cylinder-cylinder` `L > 0`; `limit > 0`. Коды: `kind`, `F`, `E1`, `E2`, `nu1`, `nu2`, `R1`, `R2`, `L`, `limit`.
2. Податливость `compliance = (1−nu1²)/E1 + (1−nu2²)/E2`; при `<= 0` отказ `calculation`; `E* = 1/compliance`.
3. `1/R = 1/R1`; для всех видов кроме `sphere-plane` добавляется `1/R2`; при `1/R <= 0` отказ `calculation`; `R = 1/(1/R)`.
4. Для `cylinder-cylinder`:
   - `b = sqrt(4·F·R/(π·L·E*))`, при `b <= 0` отказ `calculation`;
   - `p0 = 2·F/(π·b·L)`, при `p0 <= 0` отказ `calculation`;
   - `safety = limit/p0`, `a=null`, `approach=null`.
5. Для шаровых видов:
   - `a = (3·F·R/(4·E*))^(1/3)`, при `a <= 0` отказ `calculation`;
   - `p0 = 3·F/(2π·a²)`, при `p0 <= 0` отказ `calculation`;
   - `δ = a²/R`, `safety = limit/p0`, `b=null`.

## Выход

`{ok, a, b, p0, approach, safety, error}`; при отказе все числовые поля `null`.

## Отказы

`kind`, `F`, `E1`, `E2`, `nu1`, `nu2`, `R1`, `R2`, `L`, `limit`, `calculation`.

## Ограничения

- Только упругий контакт Герца для трёх явно перечисленных геометрий.
- Для цилиндров сближение не определено и возвращается `null`.
- Предел берётся только из входа; физическая применимость не доказывается.
- Метод `analyze` возвращает версионированный отчёт с `sql_used:false` и `input_mutated:false`.
