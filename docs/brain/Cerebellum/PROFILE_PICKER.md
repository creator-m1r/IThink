# Выбор сортаментного профиля

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`ProfilePickerSolver.php`](../../../AGI_php/src/Brain/Cerebellum/ProfilePickerSolver.php).  
**Процедура runtime:** `cerebellum.profile_picker` версии `1.0.0`.  
**Источник переноса:** [`RitaProfilePicker.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaProfilePicker.php).  
**Тест:** `php AGI_php/tests/engineering_core_capabilities.php`.

## Назначение

Выбор наилегчайшего профиля заданного вида по требованиям к моменту сопротивления `Wy`, моменту инерции `Iy`, высоте `h` и массе. Раньше данные читались из таблиц памяти (`RitaMemory`/`tableGen`); при переносе строки профилей передаются явным массивом. SQL, PDO и файлы не используются.

## Вход

- `profiles` — список строк профилей: `id`, `kind`, `standard`, `label_ru`, `h_mm`, `b_mm`, `s_mm`, `area_mm2`, `Iy_mm4`, `Iz_mm4`, `Wy_mm3`, `Wz_mm3`, `J_mm4`, `mass_kg_m`, `verified`.
- `need` — `kind`, `min_Wy`, `min_Iy`, `max_h`, `max_mass`.
- `operation` — `pick`, `filter`, `series`, `normalize`.
- `row` — строка для `normalize`.

## Алгоритм

1. **Нормализация строки** (`normalize`): если `area_mm2 <= 0` или `h_mm <= 0`, строка отбрасывается (`null`).
2. **Геометрия** для заглушечных значений: поддерживаются `tube_rect`, `tube_round`, `ibeam`, `channel`, `angle_equal`, `angle_unequal`; при недопустимых размерах или `2s >= h`/`2s >= b` возвращаются нули. Формулы сохранены из исходника:
   - `tube_rect`: `Iy=(b·h³−(b−2s)(h−2s)³)/12`, `Iz=(h·b³−(h−2s)(b−2s)³)/12`;
   - `tube_round`: `I=π(b⁴−(b−2s)⁴)/64`, `Wy=Wz=I/(b/2)`;
   - `ibeam`: `Iy=(b·h³−(b−s)(h−2s)³)/12`, `Iz=(2s·b³+(h−2s)s³)/12`;
   - `channel`: `Iy=s·h³/12+2(b·s³/12+b·s((h−s)/2)²)`, `Iz=(h−2s)s³/12+2s·b³/12`;
   - `angle_equal`/`angle_unequal`: `Iy=s·h³/12+b·s³/12`, `Iz=s·b³/12+h·s³/12`.
3. **Хранимые значения**: если значение каталога численно `> 1`, берётся оно; иначе (`<= 1`, заглушка) используется геометрия, а при нулевом `Wy/Wz` — `2Iy/h` и `2Iz/b`. `J` при заглушке равен `Iy+Iz`.
4. **Плотность**: `rho = mass/(A·1000)` (кг/мм³), при `mass <= 0` — `0`.
5. **Загрузка серии**: строки с `verified`, отличным от `1`, исключаются; сортировка по возрастанию `mass`, затем `h`.
6. **Фильтр**: по `kind` (по умолчанию `tube_rect`), `Wy >= min_Wy`, `Iy >= min_Iy`, `h <= max_h`, `mass <= max_mass`; нулевые ограничения не применяются.
7. **Выбор**: первый профиль отфильтрованной серии; при отсутствии — `null`.

## Выход

- `pick` → нормализованный профиль или `null`; `filter`/`series` → список профилей; `normalize` → профиль или `null`.
- `analyze` возвращает `{format:'ithink-profile-picker/1', operation, result, sql_used:false, input_mutated:false}`.
- Поля профиля: `id, kind, standard, label, h, b, s, A, Iy, Iz, Wy, Wz, J, mass, rho`.

## Ограничения

- Сортамент не встроен в код; строки профилей должны быть переданы вызывающей стороной.
- Геометрия для заглушечных значений — кандидатный расчёт, а не замена нормативного сортамента.
- Неподтверждённые строки (`verified != 1`) не используются.
