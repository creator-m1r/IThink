# Калибровка надёжности процедур по опыту

**Отдел:** Cerebellum (точность и повторяемость процедурных шагов).  
**Код:** [`SelfReliabilityCalibrator.php`](../../../AGI_php/src/Brain/Cerebellum/SelfReliabilityCalibrator.php).  
**Процедура runtime:** `cerebellum.self_reliability` версии `1.0.0`.  
**Источник переноса:** [`RitaSelfCalibration.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/evaluate/RitaSelfCalibration.php).  
**Тест:** `php AGI_php/tests/calibration_and_decision_capabilities.php`.

## Назначение

Чистые счётчики практики по классам задач (ключ класса) и расчёт надёжности как взвешенной доли успеха со стартовым приором. Отказ и правка человеком входят в знаменатель без успеха. Состояние передаётся явно; запись возвращает новое состояние, не изменяя вход и не обращаясь к БД. Надёжность — оценка опыта, а не разрешение действовать самостоятельно.

## События и веса

События: `first_pass`, `progress`, `repaired`, `blocked`, `human_fixed`, `lab_confirmed` (для каждого класса хранятся все 6 счётчиков).

Веса по умолчанию: `w_first=1.0`, `w_progress=0.35`, `w_repaired=0.8`, `w_lab=1.0`, `w_human=0.2`, `prior=0.75`, `prior_weight=3.0`. Переопределяются явным массивом `weights` (числа `>=0`; `prior ∈ [0,1]`; неизвестный ключ — ошибка).

## Алгоритм

1. **Запись `record(array $state, string $key, string $event): array`**:
   - `key = mb_substr(trim(key), 0, 60)`; пустой ключ или неизвестное событие → `InvalidArgumentException`;
   - провалидировать состояние (ключи — непустые строки, счётчики — неотрицательные целые по известным событиям; отсутствующие считаются нулями);
   - скопировать состояние, увеличить `counters[key][event]` на 1; вернуть новое состояние.
2. **Надёжность `rate(array $counters, array $weights = []): float`**:
   - `good = prior*max(0,prior_weight) + w_first*first_pass + w_progress*progress + w_repaired*repaired + w_lab*lab_confirmed`;
   - `bad = w_human*human_fixed`;
   - `total = max(0,prior_weight) + first_pass + progress + repaired + lab_confirmed + blocked + human_fixed`;
   - если `total <= 0` → `clamp(prior, 0..1)`; иначе `round(clamp((good-bad)/total, 0..1), 4)`.
3. **Статистика `stats(string $key, array $state = [], array $weights = []): array`**: `{key_name, reliability, n=Σcounters, counters}`; отсутствующий ключ даёт нулевые счётчики и надёжность `prior`.
4. **Все классы `all(array $state, array $weights = [], int $limit = 20): array`**: отсортировать по `reliability` убыванию, затем по `key_name`; `limit` зажимается в `1..200`.

## Процедура runtime

`cerebellum.self_reliability`:

- `operation='record'`: `{state?, key, event, weights?}` → `{state:newState, stats}`;
- `operation='stats'`: `{state?, key, weights?}` → статистика;
- `operation='all'`: `{state?, weights?, limit?}` → отсортированный список;
- `operation='rate'`: `{counters, weights?}` → `{reliability}`.

Результат в `output.result`. Неизвестная операция и неверные входы → `InvalidArgumentException`.

## Ошибки и ограничения

- Неизвестное событие/вес/ключ, отрицательный счётчик или вес, `prior` вне `0..1`, неверные типы → `InvalidArgumentException`.
- Источник хранил счётчики в SQL и метку времени; здесь состояние и время не ведутся — это явная чистая адаптация.
- Вход не мутируется; результат детерминирован.
