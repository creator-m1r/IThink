# Сварной угловой шов

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`WeldJointSolver.php`](../../../AGI_php/src/Brain/Cerebellum/WeldJointSolver.php).  
**Процедура runtime:** `cerebellum.weld_joint` версии `1.0.0`.  
**Источник переноса:** [`RitaWeldJoint.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaWeldJoint.php).  
**Тест:** `php AGI_php/tests/engineering_mechanics_capabilities.php`.

## Назначение

Расчёт среза и изгиба моментом в плоскости шва для сварного углового шва по явно заданному пределу среза.

## Вход

`['leg' => мм, 'length' => мм, 'F' => Н, 'M' => Н·мм, 'planes' => 1|2, 'limits' => ['shear' => МПа], 'count' => 1]`.

## Алгоритм

1. Проверки: `leg > 0`, `length > 0`, `count > 0`, `planes` равно 1 или 2, `F >= 0`, `M >= 0`, не оба нулевые, `limits.shear > 0`. Коды: `leg`, `length`, `count`, `planes`, `load`, `limit`.
2. Рабочая толщина `throat = 0.7·leg`.
3. Площадь среза `A = throat·length·planes·count`.
4. Напряжение среза `τ = F/A`.
5. Если `M > 0`: момент сопротивления `W = throat·length²·planes·count/6`, напряжение изгиба `τm = M/W`; иначе `τm = 0`.
6. Суммарное `τ_total = sqrt(τ² + τm²)`.
7. Запас `n = limits.shear/τ_total`.

## Выход

`{ok, throat, shear_stress, bending_stress, total_stress, safety, error}`; при отказе числовые поля `null`.

## Отказы

`leg`, `length`, `count`, `planes`, `load`, `limit`, `calculation`.

## Ограничения

- Коэффициент катета фиксирован `0.7`; нормативные коэффициенты не подставляются.
- Предел среза берётся только из входа.
- Метод `analyze` возвращает версионированный отчёт с `sql_used:false` и `input_mutated:false`.
