# Выравнивание слотов прототипов

**Отдел:** ParietalLobe (структурное сопоставление признаков и ролей).  
**Код:** [`PrototypeSlotAligner.php`](../../../AGI_php/src/Brain/ParietalLobe/PrototypeSlotAligner.php).  
**Процедура runtime:** `parietal.prototype_slot_align` версии `1.0.0`.  
**Источник переноса:** [`RitaSlotAligner.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/proto/RitaSlotAligner.php), [`RitaSlotCandidate.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/proto/RitaSlotCandidate.php), [`RitaSlotSpec.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/proto/RitaSlotSpec.php).  
**Тест:** `php AGI_php/tests/structural_and_prototype_capabilities.php`.

## Назначение

Детерминированно выравнивает слоты родителей из явных списков фактов. Точно совпадающие поля и функциональные роли частей сводятся в слоты; каждый слот классифицируется как `common`, `complementary`, `conflicting` или `incompatible`. Несовместимость выводится только из явных `opposite_of` и `disjoint_pairs`. Идентичность родителей не сливается и истинность не подтверждается.

## Вход

`align(array $input): array`

- `parents` — непустой список `{id, facts}` с уникальными `id`.
  - Факт: `{field, rel?, kind?, value, role?, unit?, range?, qty?, status?, proof?, set_valued?, func_role?}`:
    - `field` — непустая строка; `rel` по умолчанию `field`; `kind` ∈ `relation`, `measure` (по умолчанию `relation`);
    - `value` — скаляр; `role` — строка или `null`; `unit`, `range` — строки; `qty` — скаляр или `null`; `status` по умолчанию `known`;
    - `proof` — список непустых строк; `set_valued`, `func_role` — bool (по умолчанию `false`).
- `alphas` — карта `parent_id => число`; отрицательные значения приводятся к `0`; сумма нормализуется к `1`; при нулевой сумме доли равны; неизвестный ключ родителя отклоняется.
- `isa` — карта `концепт => список родителей`; по умолчанию `{}`.
- `opposite_of` — список `{from, to, proof?}`.
- `disjoint_pairs` — список `{a, b, proof?}`.

## Алгоритм (бумага и PHP)

1. Проверить входы и нормализовать `alphas` в порядке родителей.
2. Сгруппировать факты по `field`. Для каждого поля:
   - если `func_role` или `set_valued`: сгруппировать факты по ключу значения `func_role ? role : value`; слот на группу; `category = common`, если группа есть у всех `m` родителей, иначе `complementary`; ключ слота `rel:<rel>:role:<key>` или `rel:<rel>:<key>`;
   - иначе единственное поле: `present` — родители с фактом; различные первые значения; `category = complementary`, если `present < m`, иначе `conflicting` при числе различных значений `> 1`, иначе `common`; ключ `param:<field>` для `kind=measure`, иначе `rel:<rel>`.
3. Для каждого слота собрать кандидатов от родителей: `{value, origin_parent, share_weight=alpha[parent], proof, meta:{role, qty, status, free:false}}`.
4. Если слот `complementary`, добавить свободного кандидата `value='none'`, `origin_parent=''`, вес = сумма долей отсутствующих родителей, `proof=['free:none']`, `meta={free:true, missing:[...]}`.
5. `spec = {key, kind: (measure|relation), range, unit, required: category in (common, conflicting), single_value: (!set_valued || kind=measure)}`.
6. Проверить уникальность ключей слотов.
7. `markConflicts`: для каждого поля собрать не свободных кандидатов всех его слотов; для каждой пары от разных родителей с разными значениями проверить `oppose`:
   - `opposite_of` в любом направлении: `from === x` и (`to === y` или `isa(y,to)`), вернуть `proof`;
   - `disjoint_pairs` в любом направлении: `a` совпадает с `x` или `isa(x,a)`, `b` совпадает с `y` или `isa(y,b)`;
   - при наличии доказательства создать конфликт `{a,b,parents,proof}`, добавить в оба слота (если разные), слоты с конфликтами получают `category=incompatible`.
8. Отсортировать слоты по `spec.key`; посчитать `stats` по категориям.
9. Для каждой пары родителей `i<j` вычислить `distance`: BFS по `isa` даёт глубины предков; общий предок — с минимальным `max(depthA, depthB)`, при равенстве лексикографически меньший; `distance = depthA[ancestor] + depthB[ancestor]`; `null`, если предка нет. Для первых двух родителей также вернуть `distance` и `common_ancestor`.
10. BFS ограничен бюджетом 4096 итераций; исчерпание явно отражается флагом `depth_budget_exhausted`.

## Выход

`ithink-prototype-slot-alignment/1`: `parents`, `alphas`, `distance`, `common_ancestor`, `distances`, `slots` (отсортированные с `field`, `rel`, `kind`, `category`, `func_role`, `present`, `candidates`, `conflicts`, `spec`), `stats`, `depth_budget_exhausted`, `truth_verified=false`, `identity_merge_performed=false`, `input_mutated=false`.

## Ошибки и ограничения

- Пустой список родителей, дубликат `id`, некорректный факт, нечисловая/неизвестная доля, коллизия ключей слота, неверные `isa`/`opposite_of`/`disjoint_pairs` → `InvalidArgumentException`.
- `incompatible` не выбирает победителя; конфликт остаётся явным.
- `none` — честный свободный кандидат, а не догадка о недостающем значении.
- Вход не мутируется, результат детерминирован.
