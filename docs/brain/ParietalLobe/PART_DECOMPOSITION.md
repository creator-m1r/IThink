# Декомпозиция понятия на части, состав и материалы

**Отдел:** ParietalLobe (структурные отношения, часть-целое, материалы).  
**Код:** [`PartDecompositionEngine.php`](../../../AGI_php/src/Brain/ParietalLobe/PartDecompositionEngine.php).  
**Процедура runtime:** `parietal.decompose_concept` версии `1.0.0`.  
**Источник переноса:** [`RitaDecompose.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaDecompose.php) (неизменяемый снимок).  
**Тест:** `php AGI_php/tests/structural_and_prototype_capabilities.php`.

## Назначение

Алгоритм детерминированно разбирает понятие вниз по явно заданным отношениям `has_part`, `made_from`, `made_of`, пока не достигнет листьев. Листья классифицируются на **неделимые** (по явно заданным видам неделимого и отношениям `isa`) и **неизвестные** (дальше делить нечем, но основание неделимости не задано). Алгоритм не обращается к БД мира, не придумывает отсутствующие связи и не заявляет, что разложение доказывает тождество или сущность понятия.

## Вход

`decompose(array $input): array`

- `topic` — непустая строка, начальное понятие.
- `max_steps` — целое `1..100000`, по умолчанию `64`. При исчерпании ставится `cut=true`, частичный результат не маскируется.
- `relations` — список строк `{concept, rel, object, qty?, own?}`:
  - `rel` ∈ `has_part`, `made_from`, `made_of`;
  - `own` (bool, по умолчанию `true`) — `true` означает собственное отношение понятия, `false` — унаследованное/родовое;
  - `qty` — скаляр или `null`.
- `isa` — карта `концепт => список непосредственных родовых понятий` (для проверки `isa` и вычисления родов видов неделимого). По умолчанию `{}`.
- `leaf_kinds` — список непустых строк — виды неделимого; по умолчанию `[]`.

## Алгоритм (бумага и PHP)

Пусть `down(C, ctx)` возвращает тройку `[relation, items, qty]` по строкам `C`:

1. Собственные `has_part` (`own=true`) → `has_part`, все `object`, карта `object => qty`.
2. Иначе собственные `made_from` → `made_from`, все `object`, `[]`.
3. Иначе собственные `made_of` → `made_of`, первый `object`, `[]`.
4. Иначе если `ctx !== null && ctx !== C` → `made_of`, `[ctx]`, `[]`.
5. Иначе любые (включая `own=false`) `has_part` → `has_part`, все `object`, карта `object => qty`.
6. Иначе любые `made_from` → `made_from`, все `object`, `[]`.
7. Иначе любые `made_of` → `made_of_any`, первый `object`, `[]`.
8. Иначе `['', [], []]`.

Роды видов неделимого: `leaf_genera` — объединение непосредственных родителей всех `leaf_kinds` в `isa`. Предикат `toLeaf(C)` истинен, если `C` равен или достигает по `isa` любого `leaf_genera`.

Обход:

1. `queue = [[topic, null]]`, `near = []`, `seen = {topic}`.
2. Пока `queue` или `near` не пусты:
   - взять из `near`, если он не пуст, иначе из `queue` (FIFO);
   - вычислить `down(C, ctx)`;
   - если `items` пуст: если `C !== topic`, добавить `C` в `leaves`; продолжить;
   - если `count(steps) >= max_steps`: `cut=true`, остановиться;
   - добавить шаг `{whole:C, rel, items, qty}`;
   - если `rel === 'made_of_any'`, детей не добавлять;
   - `mine = первый собственный made_of(C)` или `ctx` (материал целого переходит к частям);
   - для каждого `child` из `items`, если он не в `seen`: пометить `seen`; контекст ребёнка = `rel === 'has_part' ? mine : null`; если `toLeaf(child)` — в `near`, иначе в `queue`.
3. Для уникальных листьев в порядке появления: если лист равен или достигает по `isa` любого `leaf_kind` — в `indivisible`, иначе в `unknown`.

## Выход

`ithink-part-decomposition/1`:

- `status` = `DECOMPOSITION_CANDIDATE_ONLY` или `BOUNDED_PARTIAL`;
- `topic`, `max_steps`, `steps` (список шагов), `step_count`;
- `leaves`, `indivisible`, `unknown`, `cut`;
- `leaf_kinds`, `leaf_genera`;
- флаги `relations_are_explicit=true`, `world_lookup_performed=false`, `identity_merge_performed=false`, `truth_verified=false`, `input_mutated=false`.

## Ошибки и ограничения

- Пустой `topic`, недопустимый `rel`, пустой `object`, неверный `own`/`qty`, некорректные `isa` или `leaf_kinds`, `max_steps` вне диапазона → `InvalidArgumentException`, частичный результат не возвращается.
- Неизвестный лист — это пробел знания, а не отрицательный факт.
- Наследование задаётся вызывающей стороной явно через `own=false` и `isa`; скрытый обход БД отсутствует.
- Вход не мутируется, результат детерминирован.
