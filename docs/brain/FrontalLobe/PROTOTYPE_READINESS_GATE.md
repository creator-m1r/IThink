# Ворота готовности прототипа

**Отдел:** FrontalLobe (исполнительный контроль и допуск к внутреннему поиску).  
**Код:** [`PrototypeReadinessGate.php`](../../../AGI_php/src/Brain/FrontalLobe/PrototypeReadinessGate.php).  
**Процедура runtime:** `frontal.proto_readiness` версии `1.0.0`.  
**Источник переноса:** [`RitaProtoReadiness.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/proto/RitaProtoReadiness.php).  
**Тест:** `php AGI_php/tests/structural_and_prototype_capabilities.php`.

## Назначение

Явные данные-ворота перед ограниченным поиском прототипов. Проверяет заполненность обязательных слотов родителей, долю подтверждённых фактов, насыщение новизной, число различных видов источников и наличие списка `unfound`. Готовый отчёт разрешает только продолжить внутренний поиск и не даёт истины, deployment или права на внешнее действие.

## Вход

`check(array $input): array`

- `parents` — список `{id, facts, slots?}` с уникальными непустыми `id`:
  - факт `{field|rel, status?}`; поле берётся как `field ?? rel`, должно быть непустым; `status` по умолчанию `''`;
  - `slots` — список строк или `{key|field}` (пустые ключи отбрасываются).
- `context`:
  - `required_slots` — список строк (общие обязательные слоты);
  - `source_kinds` — список скаляров; уникальные непустые значения приводятся к строкам;
  - `new_share` — число, по умолчанию `0.0`;
  - `unfound` — массив; **само наличие ключа** проверяется отдельно (`unfound_list`).
- `rules` — необязательные переопределения:
  - `min_confirmed_share` ∈ `[0,1]`, по умолчанию `0.8`;
  - `max_saturation_new_share` ∈ `[0,1]`, по умолчанию `0.1`;
  - `required_source_kinds` — целое `>=0`, по умолчанию `4`.

## Алгоритм (бумага и PHP)

1. Проверить входы и правила.
2. Для каждого родителя:
   - собрать `required = required_slots ∪ ключи slots ∪ field непустых фактов`, уникально;
   - `factFields` — ключи `field ?? rel` всех фактов;
   - `empty` — `required \ factFields`; при непустом списке добавить в `missing` запись `{parent, slots, reason:'slot_missing'}`;
   - для каждого факта `known++`; `confirmed++`, если `status ∈ {confirmed, almost_confirmed, verified, known}`;
   - `parents[] = {parent, facts: count, missing: empty}`.
3. `share = known > 0 ? confirmed / known : 0.0`.
4. Проверки:
   - `slots = (missing === [])`;
   - `evidence = (share >= min_confirmed_share)`;
   - `saturation = (new_share <= max_saturation_new_share)`;
   - `sources = (count(source_kinds) >= required_source_kinds)`;
   - `unfound_list = array_key_exists('unfound', context)`.
5. `failed` — имена проваленных проверок в порядке списка.
6. `ready = (failed === [])`.
7. Вернуть отчёт; доля округляется до 6 знаков.

## Выход

`ithink-prototype-readiness/1`: `ready`, `checks`, `failed`, `parents`, `evidence {confirmed, known, share}`, `source_kinds`, `unfound`, `rules`, `readiness_gate_only=true`, `truth_verified=false`, `execution_authorized=false`, `input_mutated=false`.

## Ошибки и ограничения

- Пустой/невалидный родитель, дубликат `id`, факт без `field`/`rel`, нестроковый статус, неверные типы контекста, неизвестное правило, доля вне `[0,1]`, `required_source_kinds` не целое/отрицательное → `InvalidArgumentException`.
- Отсутствие `unfound` — это провал проверки, а не доказательство отсутствия непроверенных пунктов.
- Ворота не проверяют истинность фактов и не разрешают внешние действия.
- Вход не мутируется, результат детерминирован.
