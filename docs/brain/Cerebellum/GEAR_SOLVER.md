# Прямозубая цилиндрическая передача

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`GearSolver.php`](../../../AGI_php/src/Brain/Cerebellum/GearSolver.php).  
**Процедура runtime:** `cerebellum.gear_solver` версии `1.0.0`.  
**Источник переноса:** [`RitaGear.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaGear.php).  
**Тест:** `php AGI_php/tests/engineering_mechanics_capabilities.php`.

## Назначение

Расчёт размеров прямозубой передачи, окружной силы, контактного напряжения по Герцу и изгибного напряжения с выбором определяющего запаса.

## Вход

`['m' => мм, 'z1' => зубьев, 'z2' => зубьев, 'b' => мм, 'T1' => Н·мм, 'E' => МПа, 'nu' => 0.3, 'Y' => 0.35, 'limits' => ['contact' => МПа, 'bending' => МПа]]`.

## Алгоритм

1. Проверки: `m > 0`, `z1 >= 8` и `z2 >= 8`, `b > 0`, `T1 > 0`, `E > 0`, `−1 < nu < 1`, `Y > 0`, оба предела положительны. Коды: `m`, `z`, `b`, `T`, `E`, `nu`, `Y`, `limit`.
2. `d1 = m·z1`, `d2 = m·z2`, `u = z2/z1`, `a = (d1+d2)/2`.
3. Окружная сила `Ft = 2·T1/d1`; при `Ft <= 0` отказ `calculation`.
4. Коэффициент контакта `ZH = sqrt(1/(2π(1−ν²)))`.
5. Контактное напряжение `σH = ZH·sqrt(Ft·(u+1)/(b·d1·u)·E)`.
6. Изгибное напряжение `σF = Ft/(b·m·Y)`.
7. Если `σH <= 0` или `σF <= 0` — отказ `calculation`.
8. Запасы: `contact = limits.contact/σH`, `bending = limits.bending/σF`; выбирается наименьший, имя — в `governing`.

## Выход

`{ok, d1, d2, ratio, center, force, contact_stress, bending_stress, safety, governing, error}`; при отказе числовые поля `null`, `governing=null`.

## Отказы

`m`, `z`, `b`, `T`, `E`, `nu`, `Y`, `limit`, `calculation`.

## Ограничения

- Только прямозубая цилиндрическая пара с одинаковым коэффициентом Пуассона и явным коэффициентом формы.
- Формулы дают кандидатный расчёт; нормативное проектирование передачи не подтверждается.
- Метод `analyze` возвращает версионированный отчёт с `sql_used:false` и `input_mutated:false`.
