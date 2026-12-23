# Шпоночное соединение

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`KeyJointSolver.php`](../../../AGI_php/src/Brain/Cerebellum/KeyJointSolver.php).  
**Процедура runtime:** `cerebellum.key_joint` версии `1.0.0`.  
**Источник переноса:** [`RitaKeyJoint.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaKeyJoint.php).  
**Тест:** `php AGI_php/tests/engineering_mechanics_capabilities.php`.

## Назначение

Расчёт призматической шпонки на смятие и срез с определением определяющего вида запаса.

## Вход

`['d' => мм (вал), 'b' => мм, 'h' => мм, 'l' => мм, 'T' => Н·мм, 'limits' => ['bearing' => МПа, 'shear' => МПа]]`.

## Алгоритм

1. Проверки: `d > 0`, `b > 0`, `h > 0`, `l > 0`, `T > 0`, `h < d`, оба предела положительны. Коды: `d`, `b`, `h`, `l`, `T`, `height`, `limit`.
2. Сила `F = 2·T/d`.
3. Площадь смятия `A_b = (h/2)·l`, площадь среза `A_s = b·l`; при неположительной площади отказ `calculation`.
4. `σ_b = F/A_b`, `τ = F/A_s`.
5. Запасы: `bearing = limits.bearing/σ_b`, `shear = limits.shear/τ`.
6. Выбирается наименьший запас; его имя записывается в `governing` (`bearing` или `shear`).

## Выход

`{ok, force, bearing_stress, shear_stress, safety, governing, error}`; при отказе числовые поля `null`, `governing=null`.

## Отказы

`d`, `b`, `h`, `l`, `T`, `height`, `limit`, `calculation`.

## Ограничения

- Только призматическая шпонка с проверками смятия и среза.
- Выбор посадок, концентраторы и нормативные коэффициенты не выполняются.
- Метод `analyze` возвращает версионированный отчёт с `sql_used:false` и `input_mutated:false`.
