# Творческий трансформ: перенос свойств донора на основу

**Отдел:** FrontalLobe (порождение гипотез новых понятий).  
**Код:** [`CreativeTransformPlanner.php`](../../../AGI_php/src/Brain/FrontalLobe/CreativeTransformPlanner.php).  
**Процедура runtime:** `frontal.creative_transform` версии `1.0.0`.  
**Источник переноса:** [`RitaTransform.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/imagination/RitaTransform.php).  
**Тест:** `php AGI_php/tests/perception_fraction_transform_capabilities.php`.

## Назначение

Кандидатное новое понятие: основа сохраняет свою сущность и получает **собственные** свойства донора, которых у основы нет (части `has_part`, назначение `used_for`, умения `can`). Противоположный донор отклоняется; донор без собственных частей сам становится частью основы (`self_part=true`); если после переноса выполнены и существенные признаки донора, кандидат помечается как сочетание двух сущностей (`both=true`). В долговременную память ничего не пишется.

## Вход

- `base`, `donor` — непустые строки.
- `relations` — список `{concept, rel, object, from?}`; `from` (по умолчанию `concept`) — владелец отношения (для унаследованных связей `from !== concept`).
- `isa` — карта `концепт => список родителей` (для проверки противоположности по роду).
- `essence` — список `{concept, kind, rel?, obj?, note?}`.

## Алгоритм

1. Проверить входы; если `base === donor` → `ok=false, reason='same'`.
2. Для каждого отношения `base` с `rel='opposite_of'`: если `object === donor` или `isa(donor, object)` → `ok=false, reason='opposite'`.
3. `have(c, rel)` — все `object` отношений `c` с `rel`; `own(c, rel)` — только строки с `from === c`.
4. `parts = own(donor,'has_part') \\ have(base,'has_part')`; `uses = own(donor,'used_for') \\ have(base,'used_for')`; `can = own(donor,'can') \\ have(base,'can')` (разность множеств с сохранением порядка донора).
5. `self_part = parts === []`. Если `parts`, `uses` и `can` пусты → `ok=false, reason='nothing'`.
6. `kept` — `note` первого существенного признака (`kind='essential'`) основы (`concept===base`).
7. `donorEssence` — существенные признаки донора с `rel ∈ {has_part, used_for}` и `concept===donor`. Если список не пуст: `both=true`; для каждого признака требуется наличие его `obj` в `parts ∪ uses ∪ have(base, trait.rel)`; иначе `both=false`.
8. Успешный результат `ok=true` с полями `parts`, `uses`, `can`, `both`, `kept`, `self_part`.

## Выход

`ithink-creative-transform/1`: `status=CREATIVE_TRANSFORM_CANDIDATE_ONLY`, `ok`, `base`, `donor`, `parts`, `uses`, `can`, `both`, `kept`, `reason` (`same|opposite|nothing|null`), `self_part`, `truth_verified=false`, `fact_promotion=false`, `input_mutated=false`.

## Ошибки и ограничения

- Неверные типы, пустые обязательные поля, некорректные `isa`/`essence` → `InvalidArgumentException`.
- Наследуемые свойства донора (`from !== donor`) не переносятся: только собственные, как в источнике.
- Результат — гипотеза-кандидат; проверка расчётом, САПР или человеком остаётся внешней. Запись в память не выполняется.
- Вход не мутируется; результат детерминирован.
