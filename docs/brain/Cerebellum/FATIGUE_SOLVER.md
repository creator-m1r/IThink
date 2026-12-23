# Усталость вала

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`FatigueSolver.php`](../../../AGI_php/src/Brain/Cerebellum/FatigueSolver.php).  
**Процедура runtime:** `cerebellum.fatigue_solver` версии `1.0.0`.  
**Источник переноса:** [`RitaFatigue.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaFatigue.php).  
**Тест:** `php AGI_php/tests/engineering_mechanics_capabilities.php`.

## Назначение

Расчёт параметров переменного цикла напряжений, действующей амплитуды с концентрацией и запасов по критериям Гудмана и Зодерберга. Единицы — МПа.

## Вход

`['smax' => МПа, 'smin' => МПа, 's_1' => МПа, 's_b' => МПа, 'yield' => МПа, 'ka' => 1, 'kd' => 1, 'ku' => 1, 'kv' => 1]`.

## Алгоритм

1. Проверки: `smax >= smin`, `s_1 > 0`, `s_b > 0`, `yield > 0`, каждый из `ka`, `kd`, `ku`, `kv > 0`. Коды: `smax.smin`, `s_1`, `s_b`, `yield`, `ka`, `kd`, `ku`, `kv`.
2. Амплитуда `σa = (smax−smin)/2`, среднее `σm = (smax+smin)/2`.
3. Действующая амплитуда `σa_eff = σa·ka/(kd·ku·kv)`.
4. Гудман: `demandG = σa_eff/s_1 + σm/s_b`; Зодерберг: `demandS = σa_eff/s_1 + σm/yield`.
5. Для каждого критерия: если `demand <= 1e-12`, запас `null`; иначе `1/demand` с очисткой значений меньше `1e-12` к `0.0`.
6. Амплитуда, среднее и действующая амплитуда также очищаются порогом `1e-12`.

## Выход

`{ok, amplitude, mean, effective_amplitude, goodman, soderberg, error}`. При отказе три амплитудных поля равны `0.0`, запасы `null`.

## Отказы

`smax.smin`, `s_1`, `s_b`, `yield`, `ka`, `kd`, `ku`, `kv`, `calculation`.

## Ограничения

- Оцениваются только критерии Гудмана и Зодерберга по явным параметрам.
- Кривая выносливости, число циклов и нормативные концентраторы не выводятся.
- Метод `analyze` возвращает версионированный отчёт с `sql_used:false` и `input_mutated:false`.
