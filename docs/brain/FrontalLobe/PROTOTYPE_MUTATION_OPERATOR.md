# Оператор мутации противоречивых прототипов

**Отдел:** FrontalLobe (разрешение конфликтов свёрнутых рецептов).  
**Код:** [`PrototypeMutationOperator.php`](../../../AGI_php/src/Brain/FrontalLobe/PrototypeMutationOperator.php).  
**Процедура runtime:** `frontal.proto_mutate` версии `1.0.0`.  
**Источник переноса:** [`RitaProtoMutator.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/proto/RitaProtoMutator.php).  
**Интеграция:** необязательный блок `mutation` в [`SuperpositionCollapseEngine`](../../../AGI_php/src/Brain/FrontalLobe/SuperpositionCollapseEngine.php) (`frontal.superposition_collapse`).  
**Тест:** `php AGI_php/tests/calibration_and_decision_capabilities.php`.

## Назначение

Свёртка прототипов не разрешает противоположности выбором значения, а помечает рецепт `needs_mutation`. Этот слой исполняет **явно переданный упорядоченный список** операторов над конфликтами рецепта: заменяет значение соседом по роду, сдвигает число в границы, разводит противоположности по двум узлам, сливает носители или инвертирует слоты. Неразрешённые конфликты остаются в `unhandled`, рецепт сохраняет `needs_mutation=true`. Предметные слова и операторы в PHP не зашиты — они приходят данными.

## Вход

`mutate(array $input): array`

- `recipe` — `{values: map<slot,scalar>, conflicts: list<{a:{slot,value}, b:{slot,value}}>, needs_mutation?}`.
- `slots` — выровненные слоты (из `parietal.prototype_slot_align`): используются `spec.key`, `spec.range`, `kind`, `rel`.
- `operators` — упорядоченный список `{id, action, kind?, lo?, hi?, title?}`:
  - `id` — непустой уникальный string/int;
  - `action` ∈ `replace_neighbor`, `split`, `merge`, `invert`, `shift`;
  - `kind` — `any` (по умолчанию) или вид слота; `lo`, `hi` — числа (для `shift`, по умолчанию `0.0`);
  - `title` — строка.
- Контекст явных данных:
  - `slot_kinds` — карта `rel => вид слота`;
  - `isa` — карта `концепт => список родителей`;
  - `opposite_of` — список `{from, to}`; `disjoint_pairs` — список `{a, b}`;
  - `siblings` — карта `концепт => список соседей` (используются первые 8);
  - `genus` — карта `концепт => род`; `children` — карта `концепт => список видов`.

## Алгоритм (бумага и PHP)

1. Проверить входы; скопировать `recipe.values` в строки; сохранить `recipe.conflicts`.
2. Виды слотов: `kindByKey[key] = (slot.kind === 'measure') ? 'measure' : (slot_kinds[slot.rel] ?? 'any')`. Диапазоны: `rangeByKey[key] = slot.spec.range`.
3. Для каждого конфликта `(a, b)`:
   - пустой `a` или `b` — пропустить;
   - идти по `operators` по порядку; пропускать, если `op.kind` не `any`/`''` и не совпадает с видом слота `a` или `b` (`slotKind` по ключу, `param:` → `measure`, `rel:<name>` → `slot_kinds[name] ?? 'any'`);
   - применить действие; `null` — оператор не применим, пробовать следующий;
   - при успехе заменить `values`, добавить мутацию `{kind, slot, to_slot, from, to, reason, op:id, action, title}` и перейти к следующему конфликту;
   - если ни один оператор не сработал — добавить конфликт в `unhandled`.
4. Действия:
   - `replace_neighbor`: для пар `(b→a)` и `(a→b)`: взять `slot=from.slot`, `old=from.value`, `other=to.value`, `range=rangeByKey[slot]`; перебрать `neighbors(old)`; пропустить пустых, равных `old`/`other`, `opposed(candidate, other)`, и не проходящих `inRange(candidate, range)` при непустом диапазоне; первый подходящий: `newKey = renameValue(slot, old, candidate)` (заменить суффикс `:old` на `:candidate`), удалить старый ключ, записать `values[newKey]=candidate`, мутация `kind=neighbor, reason=opposed_to:<other>`;
   - `split`: при `sa !== sb` и наличии обоих ключей заменить их на `sa|node:1 = va`, `sb|node:2 = vb`, `kind=split, reason=separated_nodes`;
   - `merge`: при `sa !== sb` и наличии ключей удалить `sb`, `kind=merge, to_slot=sa, reason=single_carrier`;
   - `invert`: поменять значения `sa` и `sb` местами, `kind=invert, reason=swapped_roles`;
   - `shift`: для `lo < hi` перебрать `(a)`, затем `(b)`: взять число (замена `,` на `.`), если не число — дальше; `target = num < lo ? lo : (num > hi ? hi : (lo+hi)/2)`; если `|target-num| < 1e-9` — вернуть `null`; записать `number(target)`, `kind=shift, reason=bounds:<lo>..<hi>`; форматирование: целое при близости `<1e-9`, иначе до 3 знаков без хвостовых нулей.
5. `neighbors(value)` = первые 8 из `siblings[value]`, затем `genus[value]`, затем `children[value]` (уникально, с сохранением порядка).
6. `opposed(x,y)`: `opposite_of` в любом направлении (`from === x` и (`to === y` или `isa(y,to)`)) либо `disjoint_pairs` в любом направлении с покрытием по `isa`.
7. `inRange(value, rangeIds)`: хотя бы один элемент списка через запятую равен значению или его роду по `isa`.
8. Обновить рецепт: `values`, `conflicts=unhandled`, `needs_mutation=(unhandled!==[])`.

## Выход

`ithink-proto-mutation/1`: `applied`, `resolved` (число мутаций), `mutations`, `unhandled`, `recipe` (обновлённый), `input_mutated=false`, `winner_selected=false`, `truth_verified=false`.

## Интеграция со свёрткой

`SuperpositionCollapseEngine::collapse()` принимает необязательный ключ `mutation` (тот же контекст + `operators`). После поиска для каждого рецепта с `needs_mutation=true` вызывается оператор; результат кладётся в `prototype['mutation']`. Итоговые флаги: `mutation_configured`, `mutation_applied`. Без `mutation` поведение прежнее.

## Ошибки и ограничения

- Некорректный рецепт/слот/конфликт/оператор/контекст, неизвестное действие, дубликат `id` → `InvalidArgumentException`.
- Мутация не выбирает победителя, не подтверждает истину и не повышает факты; результат остаётся кандидатным рецептом.
- Все соседи, противоположности и операторы должны быть переданы явно; скрытого доступа к БД нет.
- Вход не мутируется, результат детерминирован.
