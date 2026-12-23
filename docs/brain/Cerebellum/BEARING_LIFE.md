# Подшипник качения: номинальная долговечность

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`BearingLifeSolver.php`](../../../AGI_php/src/Brain/Cerebellum/BearingLifeSolver.php).  
**Процедура runtime:** `cerebellum.bearing_life` версии `1.0.0`.  
**Источник переноса:** [`RitaBearing.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaBearing.php).  
**Тест:** `php AGI_php/tests/engineering_mechanics_capabilities.php`.

## Назначение

Расчёт номинальной долговечности подшипника качения `L10`, долговечности в часах `L10h` и скорректированной долговечности по коэффициентам `a1`, `a23`.

## Вход

`['C' => Н (динамическая грузоподъёмность), 'P' => Н (эквивалентная нагрузка), 'n' => об/мин, 'kind' => 'ball|roller', 'a1' => 1, 'a23' => 1]`.

## Алгоритм

1. Проверки: `C > 0`, `P > 0`, `n > 0`, `kind` из множества `ball`/`roller`, `a1 > 0`, `a23 > 0`. Иначе коды `C`, `P`, `n`, `kind`, `a1`, `a23`.
2. Показатель: `p = 3` для `ball`, `p = 10/3` для `roller`.
3. `L10 = (C/P)^p` (млн оборотов).
4. `L10h = 10⁶·L10/(60·n)` (часы).
5. `adjusted = a1·a23·L10`.

## Выход

`{ok, p, l10, l10h, adjusted, error}`; при отказе числовые поля `null`.

## Отказы

`C`, `P`, `n`, `kind`, `a1`, `a23`, `calculation`.

## Ограничения

- Учитываются только переданные грузоподъёмность, нагрузка, частота и коэффициенты.
- Смазка, загрязнение, температура и специальные требования надёжности не моделируются.
- Метод `analyze` возвращает версионированный отчёт с `sql_used:false` и `input_mutated:false`.
