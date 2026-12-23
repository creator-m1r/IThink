# Сверка утверждений и совместность во времени

**Отдел:** TemporalLobe (временная согласованность знаний).  
**Код:** [`ClaimConsistencyAnalyzer.php`](../../../AGI_php/src/Brain/TemporalLobe/ClaimConsistencyAnalyzer.php).  
**Процедура runtime:** `temporal.claim_consistency` версии `1.0.0`.  
**Источник переноса:** [`RitaKnowInfer.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaKnowInfer.php) (части `reconcile`, `together`, `century`, `centurySpan`).  
**Тест:** `php AGI_php/tests/planning_motive_consistency_revision_capabilities.php`.

## Назначение

Чистые проверки явных знаний:
- `reconcile` — противоречия однозначных свойств, согласие и противоречие утверждений (без выбора победителя);
- `together` — могли ли две сущности существовать в одно время по явным годам рождения/смерти, с учётом спорных и неполных данных;
- `century` / `century_span` — век года и его диапазон (без нулевого года).

## Вход / операции

`analyze(array $input): array`, `operation` ∈ `reconcile`, `together`, `century`, `century_span` (по умолчанию `reconcile`).

### `reconcile`

- `props` — список `{entity, attr, value, source, ...}`; `exclude_sources` — список источников, исключаемых из рассмотрения (например производный источник);
- `single_attributes` — список однозначных атрибутов;
- `statements` — список `{id, source, subj, act, obj, neg}`; строки с `subj === ''` пропускаются.

Алгоритм:
1. Отфильтровать свойства: `source ∉ exclude_sources` и `attr ∈ single_attributes`.
2. Отсортировать по `entity`, `attr`, `source`, `value` (при равенстве — исходный индекс).
3. Сгруппировать по `entity|attr`; для каждого значения сохранить первый источник. Если различных значений `< 2` — конфликта нет. Иначе для `i = 1..` создать конфликт `{id: 'kx:<entity>:<attr>:<i>', kind:'prop', subject:entity, attr, a_value: values[0], a_source: ..., b_value: values[i], b_source: ..., rule:'conflict.single'}`.
4. Утверждения: отфильтровать `subj !== ''`, отсортировать по `source`, затем по исходному индексу. Для всех пар `i < j` с разными источниками и одинаковой тройкой `(subj, act, obj)`:
   - равный `neg` → согласие `{a:id_i, b:id_j, rel:'agrees', rule:'agree.statement'}`;
   - разный `neg` → конфликт `{id:'kx:<id_i>:<id_j>', kind:'statement', subject:id_i, attr:'neg', a_value:(string)neg_i, a_source, b_value, b_source, rule:'conflict.neg'}`.

Выход: `conflicts`, `agrees`, `conflict_count`, `agree_count`, `props_considered`, `statements_considered`.

### `together`

- `a`, `b` — непустые строки; `props` — список `{entity, attr, y_from, source}` (учитываются `attr ∈ {born, died}` и `y_from !== null`);
- `conflicts` — список `{kind, subject, attr}` (для `kind='prop'` и `attr ∈ {born,died}` атрибут удаляется из жизни сущности и попадает в `disputed`);
- `exclude_sources` — список исключаемых источников.

Алгоритм `life(id)`: отсортировать подходящие свойства по `source`, затем индекс; последнее значение по `attr` побеждает (`array_column`-семантика); затем снять спорные атрибуты из конфликтов и записать `[id, attr]` в `disputed`. Вернуть `[born ?? null, died ?? null]`.

- `invalid`: сущности с `born > died`.
- `missing`: пары `[id, attr]` для каждого отсутствующего года.
- `answer`: `unknown` при непустом `invalid`; иначе `no`, если `a.died < b.born` или `b.died < a.born`; иначе `yes`, если `missing` пуст; иначе `yes`, если год рождения одного лежит внутри полного диапазона жизни другого; иначе `unknown`.

Выход: `answer`, `a`, `b`, `missing`, `disputed`, `invalid`.

### `century` / `century_span`

`century(year)`: `year > 0 ? intdiv(year-1,100)+1 : -(intdiv(-year-1,100)+1)`.
`centurySpan(year)`: для положительного `[ (c-1)*100+1, c*100 ]`, для отрицательного `[ c*100, (c+1)*100-1 ]`.
Выход: `year`, `century`, `span`.

## Общий выход

`format = ithink-claim-consistency/1`, `operation`, соответствующие поля, `truth_verified=false`, `input_mutated=false`.

## Ошибки и ограничения

- Некорректные типы/поля, нецелый `y_from`, неизвестная операция → `InvalidArgumentException`.
- Конфликты не разрешаются молча: оба значения остаются; вывод из спорного атрибута не делается.
- SQL-запись и вычисление правил `infer` источника в этот слой не входят — только явные данные.
- Вход не мутируется; результат детерминирован.
