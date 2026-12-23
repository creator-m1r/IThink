# Болтовое соединение

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`BoltJointSolver.php`](../../../AGI_php/src/Brain/Cerebellum/BoltJointSolver.php).  
**Процедура runtime:** `cerebellum.bolt_joint` версии `1.0.0`.  
**Источник переноса:** [`RitaBoltJoint.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaBoltJoint.php).  
**Тест:** `php AGI_php/tests/engineering_mechanics_capabilities.php`.

## Назначение

Расчёт болтового соединения на срез, смятие и растяжение по явно заданным пределам с выбором определяющего запаса.

## Вход

`['d' => мм, 'area' => мм² (по резьбе), 'planes' => 1|2, 't' => мм, 'F' => Н, 'kind' => 'shear|tension', 'limits' => ['shear' => МПа, 'bearing' => МПа, 'tension' => МПа], 'count' => 1]`.

## Алгоритм

1. Проверки: `d > 0`, `area > 0`, `t > 0`, `count > 0`, `planes` равно 1 или 2, `kind` из `shear`/`tension`, `F > 0`. Коды: `d`, `area`, `t`, `count`, `planes`, `kind`, `F`.
2. Ветвь `shear`:
   - требуются положительные `limits.shear` и `limits.bearing`, иначе `limit`;
   - `τ = F/(area·planes·count)`, запас `shear = limits.shear/τ`;
   - `σ_b = F/(d·t·count)`, запас `bearing = limits.bearing/σ_b`;
   - `tension_stress = null`.
3. Ветвь `tension`:
   - требуется положительный `limits.tension`, иначе `limit`;
   - `σ = F/(area·count)`, запас `tension = limits.tension/σ`;
   - `shear_stress = null`, `bearing_stress = null`.
4. Выбирается наименьший применимый запас; имя записывается в `governing`.

## Выход

`{ok, shear_stress, bearing_stress, tension_stress, safety, governing, error}`; при отказе числовые поля `null`, `governing=null`.

## Отказы

`d`, `area`, `t`, `count`, `planes`, `kind`, `F`, `limit`, `calculation`.

## Ограничения

- Нормативные коэффициенты не подставляются; пределы берутся только из входа.
- Преднатяжение, трение и работа группы болтов не моделируются.
- Метод `analyze` возвращает версионированный отчёт с `sql_used:false` и `input_mutated:false`.
