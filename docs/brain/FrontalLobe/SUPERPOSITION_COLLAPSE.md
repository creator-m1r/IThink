# Свёртка суперпозиции прототипов под ситуацию

**Отдел:** FrontalLobe (ограниченный детерминированный поиск рецептов прототипов).  
**Код:** [`SuperpositionCollapseEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/SuperpositionCollapseEngine.php).  
**Процедура runtime:** `frontal.superposition_collapse` версии `1.0.0`.  
**Источник переноса:** [`RitaSuperposition.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/proto/RitaSuperposition.php).  
**Зависимость:** результат [`PrototypeSlotAligner`](../../../AGI_php/src/Brain/ParietalLobe/PrototypeSlotAligner.php) (`parietal.prototype_slot_align`), ворота [`PrototypeReadinessGate`](../../../AGI_php/src/Brain/FrontalLobe/PrototypeReadinessGate.php) (`frontal.proto_readiness`).  
**Тест:** `php AGI_php/tests/structural_and_prototype_capabilities.php`.

## Назначение

Свёртка выровненной суперпозиции слотов родителей под явную ситуацию: унарная фильтрация → дуговая совместность AC-3 → детерминированный ограниченный A* топ-K рецептов. Противоположности не разрешаются: рецепт помечается `needs_mutation`, но оператор мутации в этом слое не применяется. Победитель не выбирается, истинность не подтверждается, факты не повышаются.

## Вход

`collapse(array $input): array`

- `alignment` — отчёт формата `ithink-prototype-slot-alignment/1` (проверяются формат, непустые `parents`, `alphas`, уникальные `spec.key` слотов, кандидаты с числовым `share_weight`).
- `situation` — необязательный объект:
  - `forbid` — список значений/понятий (удаляется кандидат, если `matches(value, forbid)`);
  - `require` — список требуемых значений/понятий;
  - `pins` — карта `slot_key => значение` (фильтр по `matches`);
  - `bounds` — список `{param|concept, op?, val_si?}`, слот = `param:<param>`; `op ∈ {<=, >=, ==, in}`, нечисловые значения не отсекаются;
  - `environment` — `{forbid?, require?}`, объединяется с верхними списками.
- `arcs` — список `{a|from, b|to, relation?, pairs}`; `relation ∈ {requires, conflicts}` (иное трактуется как `conflicts`); для `conflicts` добавляется симметричная обратная дуга; дуги с `a===b` или неизвестными слотами пропускаются и считаются в `skipped_arc_count`.
- `options` — необязательно: `max_prototypes` ∈ `1..100` (=6), `max_nodes` ∈ `1..1000000` (=2000), `adapter_weight >= 0` (=0.5); неизвестный ключ — ошибка.
- `isa` — карта `концепт => список родителей` (для `matches` и `opposed`).
- `oppositions` — список `{a, b}`; `opposed(x,y)` истинен, если одна из сторон совпадает/достигает по `isa` `a`, а другая — `b`, в любом порядке.
- `readiness` — необязательный вход для `PrototypeReadinessGate::check()`.
- `mutation` — необязательный контекст [`PrototypeMutationOperator`](PROTOTYPE_MUTATION_OPERATOR.md) (`operators` + явные данные мира). Если задан, после поиска для каждого рецепта с `needs_mutation=true` выполняется оператор; результат помещается в `prototype['mutation']`.

## Алгоритм (бумага и PHP)

1. Проверить входы; собрать слоты по ключу, `order = сортировка ключей по строке`; домены — копии кандидатов.
2. **Унарная фильтрация** (`applyUnary`):
   - `forbid`: удалить кандидатов, где `matches(value, f)` для любого `f`;
   - `pins`: для существующего слота оставить `matches(value, pin)`;
   - `bounds`: для существующего слота `param:<name>` оставить кандидатов, прошедших `boundOk` (`<=`, `>=`, `==`/`in` с допуском `1e-9`, иначе `true`);
   - `require`: для каждого `r` по каждому слоту удалить кандидатов, где `opposed(value, r)` и не `matches(value, r)`; отметить слоты, где есть `matches`; если таких слотов нет — `inconsistent[] = {slot:'*', reason:'require_missing', value:r}`; если ровно один — привязать слот к `matches(value, r)`.
3. **Дуги AC-3**: построить прямые и обратные дуги конфликтов, направленные дуги требований. Очередь дуг, счётчик снятых кандидатов. Для дуги `a → b` сузить домен `a` до кандидатов, у которых есть поддержка в домене `b`:
   - `requires`: значения `pb`, для которых `matches(va, pa)`; если требований нет и `pairs` не пуст — поддержано; если `pairs` пуст — поддержано при непустом `b`; иначе ищется кандидат `b`, покрывающий хотя бы одно `pb`;
   - `conflicts`: при пустых `pairs` — не поддержано; поддержано, если есть кандидат `b`, не образующий ни одной пары `(va, pb)`.
   - При сужении домена вернуть в очередь дуги, ведущие в суженный слот (кроме обратной). Защита очереди 20000 шагов с явным флагом `arc_queue_guard_exhausted`.
4. После AC-3 пустой домен обязательного слота (`spec.required`) → `inconsistent[] = {slot, reason:'required_empty'}`; `consistent = (inconsistent === [])`.
5. Если передан `readiness`: выполнить ворота; при `ready !== true` — `consistent=false`, `reason='readiness_gate'`, добавить в `inconsistent` запись с `failed`.
6. Если `consistent`, запустить **A*** по активным слотам с непустым доменом в `order`:
   - стоимость кандидата `slotCost = 1 - share_weight`, плюс `adapter_weight`, если `meta.adapter === true`;
   - эвристика `suffix[i]` — сумма минимальных штрафов оставшихся слотов;
   - приоритет узла `f = g + suffix[i]`, тай-брейк лексикографическим ключом выбранных значений; число развёрнутых узлов ограничено `max_nodes`, число рецептов — `max_prototypes`;
   - рецепт: значения по слотам (ключи отсортированы), `cost`, фактические доли `parents_share` (нормализованные суммы `share_weight` по `origin_parent`, затем округление до 6), `deviation = Σ|share - alpha|`, число `free` и `adapters`, `proof` (уникальные адреса), `conflicts` — пары выбранных не свободных значений, где `opposed`, `needs_mutation = conflicts !== []`;
   - после поиска сортировка рецептов по `cost`, затем `key`, назначение `rank` с 1.
7. Если задан `mutation`: для каждого рецепта с `needs_mutation=true` вызвать `PrototypeMutationOperator`; положить результат в `prototype['mutation']`; выставить `mutation_configured` и `mutation_applied` (истинно, если хотя бы один рецепт получил `applied=true`).
8. Вернуть отчёт.

## Выход

`ithink-superposition-collapse/1`: `consistent`, `parents`, `alphas`, `distance`, `common_ancestor`, `bindings`, `slots` (key, kind, category, required, domain, values), `arcs`, `skipped_arc_count`, `removed`, `arc_queue_guard_exhausted`, `inconsistent`, `reason`, `readiness`, `prototypes`, `evaluated`, `max_prototypes`, `max_nodes`, `adapter_weight`, `mutation_configured`, `mutation_applied`, `winner_selected=false`, `truth_verified=false`, `fact_promotion_performed=false`, `input_mutated=false`.

## Ошибки и ограничения

- Неверный формат выравнивания, дубликат ключа слота, невалидные ситуация/дуги/опции/`isa`/`oppositions`, ошибки ворот готовности → `InvalidArgumentException`.
- Отсутствие поддержки у обязательного слота или провал ворот даёт `consistent=false` и пустой список прототипов, без частичного поиска.
- `needs_mutation` — явный сигнал для оператора мутации; применяется только при явно переданном `mutation`, результат остаётся кандидатным рецептом.
- Вход не мутируется, результат детерминирован.
