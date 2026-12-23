# Геометрические характеристики сечений

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`SectionPropertiesSolver.php`](../../../AGI_php/src/Brain/Cerebellum/SectionPropertiesSolver.php).  
**Процедура runtime:** `cerebellum.section_properties` версии `1.0.0`.  
**Источник переноса:** [`RitaSection.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaSection.php) (docs/84-ENG-SOLVERS.md, §9).  
**Тест:** `php AGI_php/tests/engineering_mechanics_capabilities.php`.

## Назначение

Расчёт площади, осевых моментов инерции, моментов сопротивления и полярного момента для простых сечений в мм. Вход — описание формы и размеры; SQL, файлы и внешние данные не используются. В исходном классе метод расчёта назывался `of`; при переносе он переименован в `solve` для единого контракта с остальными решателями, а добавлен чистый версионированный метод `analyze`.

## Вход

Одно из описаний:

- `['shape' => 'rect', 'b' => мм, 'h' => мм]`;
- `['shape' => 'circle', 'd' => мм]`;
- `['shape' => 'ring', 'd' => мм, 'di' => мм]`;
- `['shape' => 'ibeam', 'h' => мм, 'b' => мм, 'tw' => мм, 'tf' => мм]`.

## Алгоритм

- `rect`: `A=b·h`, `Iy=b·h³/12`, `Iz=h·b³/12`, `Wy=b·h²/6`, `Wz=h·b²/6`, `iy_torsion=null`.
- `circle`: `A=πd²/4`, `Iy=Iz=πd⁴/64`, `Wy=Wz=πd³/32`, `iy_torsion=πd⁴/32`.
- `ring`: `A=π(d²−di²)/4`, `Iy=Iz=π(d⁴−di⁴)/64`, `Wy=Wz=Iy/(d/2)`, `iy_torsion=2·Iy`.
- `ibeam`: `A=2·b·tf+(h−2tf)·tw`, `Iy=(b·h³−(b−tw)(h−2tf)³)/12`, `Iz=(2·tf·b³+(h−2tf)·tw³)/12`, `Wy=2·Iy/h`, `Wz=2·Iz/b`, `iy_torsion=null`.

Значения с модулем меньше `1e-12` приводятся к `0.0`.

## Выход

`{ok, area, iy, iz, wy, wz, iy_torsion, error}`. При отказе числовые поля равны `null`, причина — код в `error`.

## Отказы

Коды: `shape` (неизвестная форма), `b`, `h`, `d`, `di`, `tw`, `tf` (размер ≤ 0), `ring` (`di >= d`), `flange` (`2·tf >= h`), `web` (`tw >= b`), `calculation` (исключение внутри расчёта).

## Ограничения

- Сортаменты по ГОСТ и профили по таблицам не строятся.
- Результат является кандидатным расчётом; инженерная пригодность сечения не подтверждается.
- Метод `analyze` возвращает `{format, operation:'solve', result, sql_used:false, input_mutated:false}`.
